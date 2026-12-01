<?php

namespace Tests\Feature;

use App\Models\Emprestimo;
use App\Models\Livro;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LivroDetalheTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(): User
    {
        $user = User::create([
            'name' => 'Usuário Detalhes',
            'email' => 'detalhes'.uniqid().'@example.com',
            'password' => 'senha-segura',
        ]);

        $user->markEmailAsVerified();

        $this->actingAs($user);

        return $user;
    }

    /**
     * @param  array<string, mixed>  $extra
     */
    private function livro(array $extra = []): Livro
    {
        return Livro::create(array_merge([
            'titulo' => 'Livro em Detalhes',
            'autor' => 'Autor em Detalhes',
            'ano_publicacao' => 2023,
            'codigo' => '123456',
            'estoque' => 4,
        ], $extra));
    }

    public function test_card_da_listagem_abre_a_tela_de_detalhes(): void
    {
        $this->usuario();
        $livro = $this->livro();

        $this->get(route('livro.index'))
            ->assertOk()
            ->assertSee(route('livro.show', $livro), false)
            ->assertSee('Ver detalhes do livro Livro em Detalhes', false);
    }

    public function test_tela_de_detalhes_exibe_as_informacoes_do_livro(): void
    {
        $this->usuario();
        $livro = $this->livro();

        $this->get(route('livro.show', $livro))
            ->assertOk()
            ->assertSee('Livro em Detalhes')
            ->assertSee('Autor em Detalhes')
            ->assertSee('123456')
            ->assertSee('2023')
            ->assertSee('Estoque')
            ->assertSee('Seus empréstimos ativos')
            ->assertSee('Disponível')
            ->assertSee('Observação');
    }

    public function test_tela_de_detalhes_mostra_os_emprestimos_ativos_do_usuario(): void
    {
        $this->usuario();
        $livro = $this->livro(['estoque' => 2]);

        $turma = Turma::create([
            'nome_turma' => 'Turma Detalhes',
            'turno_turma' => 'manha',
            'ano_turma' => 'fundamentali',
        ]);

        $aluno = $turma->alunos()->create([
            'nome' => 'Aluno Detalhes',
            'contato' => '11999999999',
        ]);

        Emprestimo::create([
            'aluno_id' => $aluno->id,
            'livro_id' => $livro->id,
            'data_emprestimo' => today(),
            'data_devolucao_prevista' => today()->addDays(7),
        ]);

        $response = $this->get(route('livro.show', $livro));

        $response->assertOk();
        $this->assertSame(1, $response->viewData('emprestimosAtivos'));
    }

    public function test_observacao_pode_ser_salva_e_exibida(): void
    {
        $this->usuario();
        $livro = $this->livro();

        $this->put(route('livro.observacao.update', $livro), [
            'observacao' => 'Exemplar autografado pelo autor.',
        ])->assertRedirect(route('livro.show', $livro))
            ->assertSessionHas('success');

        $this->assertSame('Exemplar autografado pelo autor.', $livro->fresh()->observacao);

        $this->get(route('livro.show', $livro))
            ->assertOk()
            ->assertSee('Exemplar autografado pelo autor.');
    }

    public function test_observacao_pode_ser_removida(): void
    {
        $this->usuario();
        $livro = $this->livro(['observacao' => 'Anotação antiga']);

        $this->put(route('livro.observacao.update', $livro), [
            'observacao' => '',
        ])->assertRedirect(route('livro.show', $livro));

        $this->assertNull($livro->fresh()->observacao);
    }

    public function test_observacao_muito_longa_e_rejeitada(): void
    {
        $this->usuario();
        $livro = $this->livro();

        $this->put(route('livro.observacao.update', $livro), [
            'observacao' => str_repeat('a', 2001),
        ])->assertSessionHasErrors('observacao');

        $this->assertNull($livro->fresh()->observacao);
    }
}
