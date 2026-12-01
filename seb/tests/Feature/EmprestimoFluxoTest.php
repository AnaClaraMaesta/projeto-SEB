<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\Emprestimo;
use App\Models\Livro;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class EmprestimoFluxoTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(string $nome = 'Usuário Fluxo'): User
    {
        $user = User::create([
            'name' => $nome,
            'email' => uniqid('fluxo').'@example.com',
            'password' => 'senha-segura',
        ]);

        $user->markEmailAsVerified();

        return $user;
    }

    /**
     * @return array{0: Turma, 1: Aluno, 2: Livro}
     */
    private function cenario(User $user, int $estoque = 3, string $sufixo = ''): array
    {
        $this->actingAs($user);

        $turma = Turma::create([
            'nome_turma' => 'Turma Fluxo'.$sufixo,
            'turno_turma' => 'manha',
            'ano_turma' => 'fundamentali',
        ]);

        $aluno = $turma->alunos()->create([
            'nome' => 'Aluno Fluxo'.$sufixo,
            'contato' => '11999999999',
        ]);

        $livro = Livro::create([
            'titulo' => 'Livro Fluxo'.$sufixo,
            'autor' => 'Autor Fluxo',
            'ano_publicacao' => 2024,
            'codigo' => (string) random_int(100000, 999999),
            'estoque' => $estoque,
        ]);

        return [$turma, $aluno, $livro];
    }

    private function emprestar(Aluno $aluno, Livro $livro, array $extra = []): Emprestimo
    {
        $this->post(route('emprestimo.store'), array_merge([
            'aluno_id' => $aluno->id,
            'livro_id' => $livro->id,
            'dias_prazo' => 7,
        ], $extra))->assertRedirect(route('emprestimo.index'));

        return Emprestimo::latest('id')->firstOrFail();
    }

    public function test_devolucao_restaura_estoque_e_contador_de_emprestimos_ativos(): void
    {
        $user = $this->usuario();
        [, $aluno, $livro] = $this->cenario($user, estoque: 3);

        $emprestimo = $this->emprestar($aluno, $livro);

        $this->assertSame(2, $livro->fresh()->estoque);
        $this->assertSame(1, $livro->fresh()->emprestimos_ativos);

        $this->put(route('emprestimo.devolver', $emprestimo))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertNotNull($emprestimo->fresh()->data_devolucao);
        $this->assertSame(3, $livro->fresh()->estoque);
        $this->assertSame(0, $livro->fresh()->emprestimos_ativos);

        // Uma segunda devolução não pode devolver o exemplar duas vezes.
        $this->put(route('emprestimo.devolver', $emprestimo))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame(3, $livro->fresh()->estoque);
        $this->assertSame(0, $livro->fresh()->emprestimos_ativos);
    }

    public function test_livro_pode_ser_excluido_apos_devolucao(): void
    {
        $user = $this->usuario();
        [, $aluno, $livro] = $this->cenario($user, estoque: 1);

        $emprestimo = $this->emprestar($aluno, $livro);

        $this->put(route('emprestimo.devolver', $emprestimo))->assertRedirect();

        $this->assertSame(0, $livro->fresh()->emprestimos_ativos);

        $this->delete(route('livro.destroy', $livro))
            ->assertRedirect(route('livro.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('livros', ['id' => $livro->id]);
    }

    public function test_livro_com_emprestimo_proprio_ativo_nao_pode_ser_excluido(): void
    {
        $user = $this->usuario();
        [, $aluno, $livro] = $this->cenario($user, estoque: 1);

        $this->emprestar($aluno, $livro);

        $this->delete(route('livro.destroy', $livro))
            ->assertRedirect(route('livro.index'))
            ->assertSessionHas('error');

        $this->assertNotSoftDeleted('livros', ['id' => $livro->id]);
    }

    public function test_contador_exibido_conta_apenas_emprestimos_do_usuario(): void
    {
        $dono = $this->usuario('Dono');
        [, $alunoDono, $livro] = $this->cenario($dono, estoque: 5, sufixo: ' D');

        $this->emprestar($alunoDono, $livro);

        $outro = $this->usuario('Outro');
        [, $alunoOutro] = $this->cenario($outro, estoque: 5, sufixo: ' O');

        $this->post(route('emprestimo.store'), [
            'aluno_id' => $alunoOutro->id,
            'livro_id' => $livro->id,
            'dias_prazo' => 7,
        ])->assertRedirect();

        // O contador global continua somando os dois empréstimos...
        $this->assertSame(2, $livro->fresh()->emprestimos_ativos);

        // ...mas cada usuário vê apenas o próprio empréstimo ativo.
        foreach ([$dono, $outro] as $usuario) {
            $this->actingAs($usuario)
                ->get(route('livro.index'))
                ->assertOk()
                ->assertViewHas('livros', function ($livros) use ($livro) {
                    return (int) $livros->firstWhere('id', $livro->id)->emprestimos_ativos_atuais === 1;
                });
        }
    }

    public function test_livro_compartilhado_pode_ser_excluido_quando_so_outro_usuario_tem_emprestimo(): void
    {
        $dono = $this->usuario('Dono');
        [, , $livro] = $this->cenario($dono, estoque: 1, sufixo: ' D');

        $outro = $this->usuario('Outro');
        [, $alunoOutro] = $this->cenario($outro, estoque: 1, sufixo: ' O');

        $this->post(route('emprestimo.store'), [
            'aluno_id' => $alunoOutro->id,
            'livro_id' => $livro->id,
            'dias_prazo' => 7,
        ])->assertRedirect();

        // O dono não tem empréstimo ativo próprio, então pode remover o livro
        // mesmo que outro usuário ainda esteja com ele.
        $this->actingAs($dono)
            ->delete(route('livro.destroy', $livro))
            ->assertRedirect(route('livro.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('livros', ['id' => $livro->id]);

        $emprestimo = Emprestimo::withoutGlobalScopes()
            ->where('livro_id', $livro->id)
            ->whereNull('data_devolucao')
            ->firstOrFail();

        // O empréstimo do outro usuário continua visível e pode ser devolvido.
        $this->actingAs($outro)
            ->get(route('emprestimo.index'))
            ->assertOk()
            ->assertSee($livro->titulo);

        $this->put(route('emprestimo.devolver', $emprestimo))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertNotNull($emprestimo->fresh()->data_devolucao);
    }

    public function test_excluir_historico_remove_apenas_devolvidos_do_usuario_logado(): void
    {
        $user = $this->usuario('Usuário A');
        [$turmaA, $alunoA, $livroA] = $this->cenario($user, sufixo: ' A');

        $ativoA = $this->emprestar($alunoA, $livroA);

        $devolvidoA = Emprestimo::create([
            'aluno_id' => $alunoA->id,
            'livro_id' => $livroA->id,
            'data_emprestimo' => today()->subDays(10),
            'data_devolucao_prevista' => today()->subDays(3),
            'data_devolucao' => today()->subDay(),
        ]);

        $outro = $this->usuario('Usuário B');
        [$turmaB, $alunoB, $livroB] = $this->cenario($outro, sufixo: ' B');

        $devolvidoB = Emprestimo::create([
            'aluno_id' => $alunoB->id,
            'livro_id' => $livroB->id,
            'data_emprestimo' => today()->subDays(10),
            'data_devolucao_prevista' => today()->subDays(3),
            'data_devolucao' => today()->subDay(),
        ]);

        $this->actingAs($user)
            ->delete(route('emprestimo.destroyDevolvidos'))
            ->assertRedirect(route('emprestimo.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted('emprestimo', ['id' => $devolvidoA->id]);
        $this->assertNotSoftDeleted('emprestimo', ['id' => $ativoA->id]);
        $this->assertNotSoftDeleted('emprestimo', ['id' => $devolvidoB->id]);

        // O histórico do outro usuário continua acessível para ele.
        $this->actingAs($outro)
            ->get(route('emprestimo.index'))
            ->assertOk()
            ->assertSee($livroB->titulo);
    }

    public function test_historico_de_aluno_removido_continua_visivel(): void
    {
        $user = $this->usuario();
        [$turma, $aluno, $livro] = $this->cenario($user);

        $emprestimo = $this->emprestar($aluno, $livro);
        $this->put(route('emprestimo.devolver', $emprestimo))->assertRedirect();

        $this->delete(route('aluno.destroy', [$turma, $aluno]))
            ->assertRedirect(route('turma.show', $turma));

        $this->assertSoftDeleted('alunos', ['id' => $aluno->id]);

        $this->get(route('emprestimo.index'))
            ->assertOk()
            ->assertSee($aluno->nome)
            ->assertSee($livro->titulo);
    }

    public function test_estoque_pode_chegar_a_zero_e_bloqueia_novos_emprestimos(): void
    {
        $user = $this->usuario();
        [, $aluno, $livro] = $this->cenario($user, estoque: 1);

        // O livro com um único exemplar já aparece na lista de empréstimos.
        $this->get(route('livro.index'))
            ->assertOk()
            ->assertSee('1 em estoque');

        $emprestimo = $this->emprestar($aluno, $livro);

        $this->assertSame(0, $livro->fresh()->estoque);
        $this->assertSame(1, $livro->fresh()->emprestimos_ativos);
        $this->assertSame('Indisponível', $livro->fresh()->status);

        // Sem exemplares disponíveis, um novo empréstimo é recusado.
        $this->post(route('emprestimo.store'), [
            'aluno_id' => $aluno->id,
            'livro_id' => $livro->id,
            'dias_prazo' => 7,
            'confirmado' => 1,
        ])->assertSessionHasErrors('livro_id');

        $this->assertSame(1, Emprestimo::count());

        // A devolução restaura o exemplar e o contador volta a zero.
        $this->put(route('emprestimo.devolver', $emprestimo))->assertRedirect();

        $this->assertSame(1, $livro->fresh()->estoque);
        $this->assertSame(0, $livro->fresh()->emprestimos_ativos);
        $this->assertSame('Disponível', $livro->fresh()->status);
    }

    public function test_aluno_com_atraso_exige_confirmacao_para_novo_emprestimo(): void
    {
        $user = $this->usuario();
        [, $aluno, $livro] = $this->cenario($user, estoque: 3);

        Emprestimo::create([
            'aluno_id' => $aluno->id,
            'livro_id' => $livro->id,
            'data_emprestimo' => today()->subDays(10),
            'data_devolucao_prevista' => today()->subDays(3),
        ]);

        $this->post(route('emprestimo.store'), [
            'aluno_id' => $aluno->id,
            'livro_id' => $livro->id,
            'dias_prazo' => 7,
        ])->assertSessionHasErrors('pendencia');

        $this->assertSame(1, Emprestimo::count());

        $this->emprestar($aluno, $livro, ['confirmado' => 1]);

        $this->assertSame(2, Emprestimo::count());
    }

    public function test_contadores_de_emprestimos_aparecem_nas_listagens(): void
    {
        $user = $this->usuario();
        [$turma, $aluno, $livro] = $this->cenario($user, estoque: 3);

        $this->emprestar($aluno, $livro);

        Emprestimo::create([
            'aluno_id' => $aluno->id,
            'livro_id' => $livro->id,
            'data_emprestimo' => today()->subDays(10),
            'data_devolucao_prevista' => today()->subDays(3),
            'data_devolucao' => today()->subDay(),
        ]);

        $this->get(route('aluno.index'))
            ->assertOk()
            ->assertViewHas('alunos', function ($alunos) {
                $aluno = $alunos->first();

                return (int) $aluno->emprestimos_total === 2
                    && (int) $aluno->devolucoes_total === 1
                    && $aluno->statusLabel === 'Empréstimo ativo';
            });

        $this->get(route('turma.show', $turma))
            ->assertOk()
            ->assertViewHas('turma', function ($turma) {
                $aluno = $turma->alunos->first();

                return (int) $aluno->emprestimos_total === 2
                    && (int) $aluno->devolucoes_total === 1;
            });
    }

    public function test_relatorios_pdf_recebem_os_contadores_de_emprestimos(): void
    {
        $user = $this->usuario();
        [$turma, $aluno, $livro] = $this->cenario($user, estoque: 3);

        $this->emprestar($aluno, $livro);

        $dadosAlunoPdf = null;
        View::composer('aluno.pdf', function ($view) use (&$dadosAlunoPdf) {
            $dadosAlunoPdf = $view->getData();
        });

        $this->get(route('aluno.pdfGeral'))->assertOk();

        $this->assertNotNull($dadosAlunoPdf);
        $this->assertSame(1, (int) $dadosAlunoPdf['alunos']->first()->emprestimos_total);

        $dadosTurmaPdf = null;
        View::composer('turma.pdf', function ($view) use (&$dadosTurmaPdf) {
            $dadosTurmaPdf = $view->getData();
        });

        $this->get(route('turma.pdf'))->assertOk();

        $this->assertNotNull($dadosTurmaPdf);
        $this->assertSame(1, (int) $dadosTurmaPdf['turmas']->first()->alunos->sum('emprestimos_total'));
    }

    public function test_pagina_de_emprestimos_renderiza_sem_marcadores_de_conflito(): void
    {
        $user = $this->usuario();
        $this->cenario($user);

        $this->get(route('emprestimo.index'))
            ->assertOk()
            ->assertDontSee('<<<<<<<', false)
            ->assertDontSee('>>>>>>>', false)
            ->assertSee('[x-cloak]', false);
    }
}
