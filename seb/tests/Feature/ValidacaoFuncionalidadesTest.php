<?php

namespace Tests\Feature;

use App\Models\Emprestimo;
use App\Models\Livro;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ValidacaoFuncionalidadesTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(bool $verificado = true, string $nome = 'Usuário Validação'): User
    {
        $user = User::create([
            'name' => $nome,
            'email' => uniqid('validacao').'@example.com',
            'password' => 'senha-segura',
        ]);

        if ($verificado) {
            $user->markEmailAsVerified();
        }

        return $user;
    }

    private function criarTurma(string $nome = 'Turma Validação'): Turma
    {
        return Turma::create([
            'nome_turma' => $nome,
            'turno_turma' => 'manha',
            'ano_turma' => 'em',
        ]);
    }

    private function criarLivro(string $codigo = '654321'): Livro
    {
        return Livro::create([
            'titulo' => 'Livro Validação',
            'autor' => 'Autor Validação',
            'ano_publicacao' => 2024,
            'codigo' => $codigo,
            'estoque' => 2,
        ]);
    }

    public function test_paginas_publicas_e_controle_de_acesso(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('usuarios.create'))->assertOk();
        $this->get(route('password.request'))->assertOk();

        $this->get(route('turma.index'))->assertRedirect(route('login'));

        $naoVerificado = $this->usuario(verificado: false);

        $this->actingAs($naoVerificado)
            ->get(route('turma.index'))
            ->assertRedirect(route('verification.notice'));

        $this->actingAs($naoVerificado)->get(route('verification.notice'))->assertOk();
        $this->actingAs($naoVerificado)->get(route('usuarios.logout'))->assertOk();
    }

    public function test_cadastro_de_conta_autentica_e_exige_verificacao(): void
    {
        $email = uniqid('novo').'@example.com';

        $this->post(route('usuarios.store'), [
            'name' => 'Novo Usuário',
            'email' => $email,
            'password' => 'senha-segura',
        ])->assertRedirect(route('verification.notice'));

        $this->assertAuthenticated();

        $user = User::where('email', $email)->firstOrFail();

        $this->assertFalse($user->hasVerifiedEmail());
    }

    public function test_cadastro_com_email_existente_mostra_erro_no_campo_sem_alerta(): void
    {
        $user = $this->usuario();

        $this->followingRedirects()
            ->from(route('usuarios.create'))
            ->post(route('usuarios.store'), [
                'name' => 'Outro Usuário',
                'email' => $user->email,
                'password' => 'senha-segura',
            ])
            ->assertOk()
            ->assertSee('Já existe uma conta com esse e-mail.')
            ->assertDontSee('Swal.fire');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_login_e_logout_funcionam(): void
    {
        $user = $this->usuario();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'senha-segura',
        ])->assertRedirect(route('turma.index'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_verificacao_de_email_ativa_a_conta(): void
    {
        $user = $this->usuario(verificado: false);

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertRedirect()
            ->assertSessionHas('status');

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);

        $this->actingAs($user)->get($url)->assertRedirect('/turmas');

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_crud_de_turmas_e_alunos_com_relatorios(): void
    {
        $this->actingAs($this->usuario());

        $this->post(route('turma.store'), [
            'nome_turma' => 'Turma Validação',
            'turno_turma' => 'manha',
            'ano_turma' => 'em',
        ])->assertRedirect(route('turma.index'));

        $turma = Turma::firstOrFail();

        $this->get(route('turma.index'))->assertOk()->assertSee('Turma Validação');
        $this->get(route('turma.show', $turma))->assertOk()->assertSee('Turma Validação');

        $this->put(route('turma.update', $turma), [
            'nome_turma' => 'Turma Validação Editada',
            'turno_turma' => 'tarde',
            'ano_turma' => 'fundamentalii',
        ])->assertRedirect(route('turma.index'));

        $this->assertDatabaseHas('turmas', [
            'id' => $turma->id,
            'nome_turma' => 'Turma Validação Editada',
        ]);

        $this->from(route('aluno.index'))->post(route('aluno.store', $turma), [
            'nome' => 'Aluno Validação',
            'contato' => '11999998888',
        ])->assertRedirect(route('aluno.index'));

        $aluno = $turma->alunos()->firstOrFail();

        $this->get(route('aluno.index'))->assertOk()->assertSee('Aluno Validação');
        $this->get(route('aluno.pdfGeral'))->assertDownload('alunos_geral.pdf');
        $this->get(route('aluno.pdf', $turma))->assertOk();
        $this->get(route('turma.pdf'))->assertDownload('relatorio_turmas.pdf');

        $this->from(route('aluno.index'))->put(route('aluno.update', [$turma, $aluno]), [
            'nome' => 'Aluno Validação Editado',
            'contato' => '11999998888',
        ])->assertRedirect(route('aluno.index'));

        $this->assertDatabaseHas('alunos', [
            'id' => $aluno->id,
            'nome' => 'Aluno Validação Editado',
        ]);

        $this->from(route('aluno.index'))
            ->delete(route('aluno.destroy', [$turma, $aluno]))
            ->assertRedirect(route('aluno.index'));

        $this->assertSoftDeleted('alunos', ['id' => $aluno->id]);

        $this->delete(route('turma.destroy', $turma))
            ->assertRedirect(route('turma.index'));

        $this->assertSoftDeleted('turmas', ['id' => $turma->id]);
    }

    public function test_contato_do_aluno_e_formatado_nas_listagens(): void
    {
        $this->actingAs($this->usuario());

        $turma = $this->criarTurma('Turma Contato');

        $turma->alunos()->create([
            'nome' => 'Aluno Telefone',
            'contato' => '11999998888',
        ]);

        $turma->alunos()->create([
            'nome' => 'Aluno E-mail',
            'contato' => 'responsavel@example.com',
        ]);

        foreach ([route('aluno.index'), route('turma.show', $turma)] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('(11) 9 9999-8888')
                ->assertSee('responsavel@example.com');
        }
    }

    public function test_crud_de_livros_e_fluxo_completo_de_emprestimo(): void
    {
        $this->actingAs($this->usuario());

        $this->post(route('livro.store'), [
            'titulo' => 'Livro Validação',
            'autor' => 'Autor Validação',
            'ano_publicacao' => 2024,
            'codigo' => '654321',
            'estoque' => 2,
        ])->assertRedirect(route('livro.index'))
            ->assertSessionHas('codigo_barras_livro_id');

        $livro = Livro::firstOrFail();

        $this->get(route('livro.index'))->assertOk()->assertSee('Livro Validação');
        $this->get(route('livro.show', $livro))->assertOk()->assertSee('Livro Validação');

        $this->put(route('livro.update', $livro), [
            'titulo' => 'Livro Validação Editado',
            'autor' => 'Autor Validação',
            'ano_publicacao' => 2024,
            'codigo' => '654321',
            'estoque' => 2,
        ])->assertRedirect(route('livro.index'));

        $this->assertDatabaseHas('livros', [
            'id' => $livro->id,
            'titulo' => 'Livro Validação Editado',
        ]);

        $this->put(route('livro.observacao.update', $livro), [
            'observacao' => 'Observação de validação.',
        ])->assertRedirect(route('livro.show', $livro));

        $this->assertDatabaseHas('livros', [
            'id' => $livro->id,
            'observacao' => 'Observação de validação.',
        ]);

        $this->get(route('livro.pdf'))->assertDownload('relatorio_livros.pdf');
        $this->get(route('livro.codigoBarras', $livro))->assertOk();
        $this->get(route('livro.codigoBarras', ['livro' => $livro, 'download' => 1]))
            ->assertDownload('codigo_barras_livro_'.$livro->id.'.pdf');

        $turma = $this->criarTurma('Turma Empréstimo Validação');
        $aluno = $turma->alunos()->create([
            'nome' => 'Aluno Empréstimo Validação',
            'contato' => '11999998888',
        ]);

        $this->post(route('emprestimo.store'), [
            'aluno_id' => $aluno->id,
            'livro_id' => $livro->id,
            'dias_prazo' => 7,
        ])->assertRedirect(route('emprestimo.index'))
            ->assertSessionHas('nota_emprestimo_id');

        $emprestimo = Emprestimo::firstOrFail();

        $this->assertSame(1, $livro->fresh()->estoque);

        $this->get(route('emprestimo.index'))->assertOk()->assertSee('Aluno Empréstimo Validação');
        $this->get(route('emprestimo.pdf'))->assertDownload('relatorio_emprestimos.pdf');
        $this->get(route('emprestimo.nota', $emprestimo))->assertOk();
        $this->get(route('emprestimo.nota', ['emprestimo' => $emprestimo, 'download' => 1]))
            ->assertDownload('nota_emprestimo_'.$emprestimo->id.'.pdf');

        $this->put(route('emprestimo.devolver', $emprestimo))->assertRedirect();

        $this->assertNotNull($emprestimo->fresh()->data_devolucao);
        $this->assertSame(2, $livro->fresh()->estoque);

        $this->delete(route('emprestimo.destroy', $emprestimo))->assertRedirect();

        $this->assertSoftDeleted('emprestimo', ['id' => $emprestimo->id]);

        $this->delete(route('emprestimo.destroyDevolvidos'))
            ->assertRedirect(route('emprestimo.index'));

        $this->delete(route('livro.destroy', $livro))->assertRedirect(route('livro.index'));

        $this->assertSoftDeleted('livros', ['id' => $livro->id]);
    }

    public function test_perfil_permite_atualizar_nome_e_senha(): void
    {
        $user = $this->usuario();
        $this->actingAs($user);

        $this->get(route('usuarios.edit', $user->id))->assertOk();

        $this->put(route('usuarios.update', $user->id), [
            'name' => 'Nome Atualizado',
            'email' => $user->email,
            'password' => 'nova-senha-segura',
        ])->assertRedirect(route('usuarios.edit', $user->id));

        $user->refresh();

        $this->assertSame('Nome Atualizado', $user->name);
        $this->assertTrue(Hash::check('nova-senha-segura', $user->password));
    }

    public function test_troca_de_email_exige_nova_verificacao(): void
    {
        $user = $this->usuario();
        $this->actingAs($user);

        $novoEmail = uniqid('trocado').'@example.com';

        $this->put(route('usuarios.update', $user->id), [
            'name' => $user->name,
            'email' => $novoEmail,
        ])->assertRedirect(route('verification.notice'));

        $user->refresh();

        $this->assertSame($novoEmail, $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_usuario_nao_acessa_dados_de_outro(): void
    {
        $dono = $this->usuario(nome: 'Dono dos Dados');
        $this->actingAs($dono);

        $turma = $this->criarTurma('Turma do Dono');
        $livro = $this->criarLivro('123456');

        $intruso = $this->usuario(nome: 'Usuário Intruso');
        $this->actingAs($intruso);

        $this->get(route('turma.show', $turma))->assertNotFound();
        $this->put(route('turma.update', $turma), [
            'nome_turma' => 'Tentativa de Alteração',
            'turno_turma' => 'noite',
            'ano_turma' => 'em',
        ])->assertNotFound();
        $this->delete(route('turma.destroy', $turma))->assertNotFound();

        $this->get(route('usuarios.edit', $dono->id))->assertForbidden();

        // Livros são compartilhados, mas os empréstimos do dono não aparecem
        // como empréstimos ativos do usuário intruso.
        $this->get(route('livro.show', $livro))
            ->assertOk()
            ->assertViewHas('emprestimosAtivos', 0);
    }
}
