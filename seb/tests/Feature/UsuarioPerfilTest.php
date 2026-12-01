<?php

namespace Tests\Feature;

use App\Models\Emprestimo;
use App\Models\Livro;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UsuarioPerfilTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(): User
    {
        $user = User::create([
            'name' => 'Usuário Perfil',
            'email' => 'perfil'.uniqid().'@example.com',
            'password' => 'senha-segura',
        ]);

        $user->markEmailAsVerified();

        $this->actingAs($user);

        return $user;
    }

    public function test_edicao_de_usuario_mostra_a_quantidade_de_turmas_criadas(): void
    {
        $user = $this->usuario();

        Turma::create([
            'nome_turma' => 'Turma A',
            'turno_turma' => 'manha',
            'ano_turma' => 'fundamentali',
        ]);

        Turma::create([
            'nome_turma' => 'Turma B',
            'turno_turma' => 'tarde',
            'ano_turma' => 'em',
        ]);

        $this->get(route('usuarios.edit', $user->id))
            ->assertOk()
            ->assertViewHas('turmas', fn ($turmas) => $turmas->count() === 2)
            ->assertSee('2 turmas criadas');
    }

    public function test_edicao_de_usuario_sem_turmas_mostra_zero(): void
    {
        $user = $this->usuario();

        $this->get(route('usuarios.edit', $user->id))
            ->assertOk()
            ->assertViewHas('turmas', fn ($turmas) => $turmas->isEmpty())
            ->assertSee('0 turmas criadas');
    }

    public function test_usuario_nao_pode_editar_o_perfil_de_outro(): void
    {
        $this->usuario();

        $outro = User::create([
            'name' => 'Outro Usuário',
            'email' => 'outro'.uniqid().'@example.com',
            'password' => 'senha-segura',
        ]);

        $this->get(route('usuarios.edit', $outro->id))->assertForbidden();
    }

    public function test_perfil_mostra_o_botao_e_o_modal_de_exclusao_da_conta(): void
    {
        $user = $this->usuario();

        $this->get(route('usuarios.edit', $user->id))
            ->assertOk()
            ->assertSee('Excluir conta')
            ->assertSee('abrir-excluir-conta', false)
            ->assertSee('senha_exclusao', false)
            ->assertSee(route('usuarios.destroy', $user->id), false);
    }

    public function test_perfil_avisa_quando_a_conta_tem_emprestimo_em_aberto(): void
    {
        $user = $this->usuario();

        $this->criarEmprestimoEmAberto();

        $this->get(route('usuarios.edit', $user->id))
            ->assertOk()
            ->assertViewHas('possuiEmprestimoAtivo', true)
            ->assertSee('Sua conta possui empréstimos em aberto e não pode ser excluída.');
    }

    public function test_excluir_conta_exige_a_senha_correta(): void
    {
        $user = $this->usuario();

        $this->delete(route('usuarios.destroy', $user->id), [
            'senha_exclusao' => 'senha-errada',
        ])->assertSessionHasErrors('senha_exclusao');

        $this->assertDatabaseHas('users', ['id' => $user->id]);
        $this->assertAuthenticatedAs($user);
    }

    public function test_excluir_conta_com_a_senha_correta_remove_e_desloga(): void
    {
        $user = $this->usuario();

        $this->delete(route('usuarios.destroy', $user->id), [
            'senha_exclusao' => 'senha-segura',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertGuest();
    }

    public function test_excluir_conta_com_emprestimo_em_aberto_e_bloqueada(): void
    {
        $user = $this->usuario();

        $this->criarEmprestimoEmAberto();

        $this->delete(route('usuarios.destroy', $user->id), [
            'senha_exclusao' => 'senha-segura',
        ])->assertSessionHasErrors('senha_exclusao');

        $this->assertDatabaseHas('users', ['id' => $user->id]);
        $this->assertAuthenticatedAs($user);
    }

    private function criarEmprestimoEmAberto(): void
    {
        $turma = Turma::create([
            'nome_turma' => 'Turma Empréstimo',
            'turno_turma' => 'manha',
            'ano_turma' => 'fundamentali',
        ]);

        $aluno = $turma->alunos()->create([
            'nome' => 'Aluno Empréstimo',
            'contato' => '11999999999',
        ]);

        $livro = Livro::create([
            'titulo' => 'Livro Empréstimo',
            'autor' => 'Autor Empréstimo',
            'ano_publicacao' => 2024,
            'codigo' => '112233',
            'estoque' => 1,
        ]);

        Emprestimo::create([
            'aluno_id' => $aluno->id,
            'livro_id' => $livro->id,
            'data_emprestimo' => today(),
            'data_devolucao_prevista' => today()->addDays(7),
        ]);
    }
}
