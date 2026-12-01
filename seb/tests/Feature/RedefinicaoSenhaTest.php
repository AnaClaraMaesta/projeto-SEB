<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\CustomEmailResetSenha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class RedefinicaoSenhaTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(): User
    {
        $user = User::create([
            'name' => 'Usuário Redefinição',
            'email' => 'redefinicao'.uniqid().'@example.com',
            'password' => 'senha-antiga',
        ]);

        $user->markEmailAsVerified();

        return $user;
    }

    private function linkDeRedefinicao(User $user, ?string $token = null): string
    {
        return URL::temporarySignedRoute(
            'password.reset',
            now()->addMinutes(30),
            [
                'token' => $token ?? Password::createToken($user),
                'email' => $user->email,
            ]
        );
    }

    public function test_tela_de_esqueci_a_senha_esta_disponivel(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Redefinir Senha');
    }

    public function test_email_valido_recebe_o_link_de_redefinicao(): void
    {
        Notification::fake();

        $user = $this->usuario();
        $url = null;

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status');

        Notification::assertSentTo(
            $user,
            CustomEmailResetSenha::class,
            function (CustomEmailResetSenha $notification) use ($user, &$url) {
                $url = $notification->toMail($user)->actionUrl;

                return true;
            }
        );

        $this->assertNotNull($url);
        $this->get($url)
            ->assertOk()
            ->assertSee('Criar nova senha')
            ->assertSee($user->email);
    }

    public function test_email_com_formato_invalido_nao_recebe_link(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'email-sem-dominio@localhost'])
            ->assertSessionHasErrors('email');

        Notification::assertNothingSent();
    }

    public function test_email_nao_cadastrado_recebe_resposta_generica(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'nao-cadastrado@example.com'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    public function test_link_abre_o_formulario_de_nova_senha(): void
    {
        $user = $this->usuario();

        $this->get($this->linkDeRedefinicao($user))
            ->assertOk()
            ->assertSee('Criar nova senha')
            ->assertSee($user->email);
    }

    public function test_link_sem_assinatura_valida_e_rejeitado(): void
    {
        $user = $this->usuario();

        $this->get(route('password.reset', [
            'token' => Password::createToken($user),
            'email' => $user->email,
        ]))->assertForbidden();
    }

    public function test_senha_e_redefinida_e_usuario_volta_para_o_login(): void
    {
        $user = $this->usuario();
        $token = Password::createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'nova-senha-segura',
            'password_confirmation' => 'nova-senha-segura',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Senha redefinida com sucesso!');

        $user->refresh();

        $this->assertTrue(Hash::check('nova-senha-segura', $user->password));
        $this->assertFalse(Hash::check('senha-antiga', $user->password));

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'nova-senha-segura',
        ])->assertRedirect(route('turma.index'));
    }

    public function test_token_invalido_nao_altera_a_senha(): void
    {
        $user = $this->usuario();

        $this->post(route('password.update'), [
            'token' => 'token-invalido',
            'email' => $user->email,
            'password' => 'nova-senha-segura',
            'password_confirmation' => 'nova-senha-segura',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('senha-antiga', $user->fresh()->password));
    }

    public function test_cadastro_rejeita_email_fora_do_formato_padrao(): void
    {
        $this->post(route('usuarios.store'), [
            'name' => 'Novo Usuário',
            'email' => 'email-sem-dominio@localhost',
            'password' => 'senha-segura',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', ['name' => 'Novo Usuário']);
    }

    public function test_edicao_de_usuario_rejeita_email_fora_do_formato_padrao(): void
    {
        $user = $this->usuario();

        $this->actingAs($user)
            ->put(route('usuarios.update', $user->id), [
                'name' => $user->name,
                'email' => 'email-sem-dominio@localhost',
            ])
            ->assertSessionHasErrors('email');

        $this->assertSame($user->email, $user->fresh()->email);
    }

    public function test_edicao_de_usuario_aceita_email_com_formato_padrao(): void
    {
        $user = $this->usuario();

        $this->actingAs($user)
            ->put(route('usuarios.update', $user->id), [
                'name' => $user->name,
                'email' => 'novo-email@example.com',
            ])
            ->assertRedirect(route('verification.notice'));

        $this->assertSame('novo-email@example.com', $user->fresh()->email);
    }
}
