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

class AlunoRankingEmprestimosTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Turma $turma;

    private Livro $livro;

    /** @var array<string, Aluno> */
    private array $alunos;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Usuário Ranking',
            'email' => 'ranking'.uniqid().'@example.com',
            'password' => 'senha-segura',
        ]);

        $this->user->markEmailAsVerified();
        $this->actingAs($this->user);

        $this->turma = Turma::create([
            'nome_turma' => 'Turma Ranking',
            'turno_turma' => 'manha',
            'ano_turma' => 'fundamentali',
        ]);

        $this->livro = Livro::create([
            'titulo' => 'Livro Ranking',
            'autor' => 'Autor Ranking',
            'ano_publicacao' => 2024,
            'codigo' => '778899',
            'estoque' => 10,
        ]);

        $this->alunos = [
            'ana' => $this->turma->alunos()->create([
                'nome' => 'Ana',
                'contato' => '11999999991',
            ]),
            'bruno' => $this->turma->alunos()->create([
                'nome' => 'Bruno',
                'contato' => '11999999992',
            ]),
            'carla' => $this->turma->alunos()->create([
                'nome' => 'Carla',
                'contato' => '11999999993',
            ]),
            'diego' => $this->turma->alunos()->create([
                'nome' => 'Diego',
                'contato' => '11999999994',
            ]),
        ];

        // Ana: 3 devoluções dentro do período, 1 em aberto e 1 fora do período.
        $this->emprestimo('ana', '2026-01-02', '2026-01-09', '2026-01-09');
        $this->emprestimo('ana', '2026-01-05', '2026-01-12', '2026-01-12');
        $this->emprestimo('ana', '2026-01-10', '2026-01-17', '2026-01-20');
        $this->emprestimo('ana', '2026-01-15', '2026-01-22');
        $this->emprestimo('ana', '2025-12-20', '2025-12-27', '2025-12-27');

        // Bruno: 2 devoluções dentro do período, sendo uma em atraso, e 1 em aberto.
        $this->emprestimo('bruno', '2026-01-03', '2026-01-10', '2026-01-10');
        $this->emprestimo('bruno', '2026-01-08', '2026-01-15', '2026-01-25');
        $this->emprestimo('bruno', '2026-01-12', '2026-01-19');

        // Carla: nenhuma devolução dentro do período, apenas empréstimo em aberto.
        $this->emprestimo('carla', '2026-01-04', '2026-01-11');

        // Diego: devolução depois do período.
        $this->emprestimo('diego', '2026-01-06', '2026-01-13', '2026-02-02');
    }

    private function emprestimo(
        string $aluno,
        string $dataEmprestimo,
        string $dataPrevista,
        ?string $dataDevolucao = null
    ): Emprestimo {
        return Emprestimo::create([
            'aluno_id' => $this->alunos[$aluno]->id,
            'livro_id' => $this->livro->id,
            'data_emprestimo' => $dataEmprestimo,
            'data_devolucao_prevista' => $dataPrevista,
            'data_devolucao' => $dataDevolucao,
        ]);
    }

    private function filtros(): array
    {
        return [
            'ordenar' => 'emprestimos',
            'data_inicio' => '2026-01-01',
            'data_fim' => '2026-01-31',
        ];
    }

    public function test_filtro_lista_apenas_devolvidos_no_periodo_em_ordem_de_quantidade(): void
    {
        $this->get(route('aluno.index', $this->filtros()))
            ->assertOk()
            ->assertViewHas('ordenarPorEmprestimos', true)
            ->assertViewHas('alunos', function ($alunos) {
                return $alunos->pluck('nome')->all() === ['Ana', 'Bruno']
                    && (int) $alunos[0]->emprestimos_periodo === 3
                    && (int) $alunos[1]->emprestimos_periodo === 2;
            });
    }

    public function test_filtro_tambem_ordena_os_alunos_nos_detalhes_da_turma(): void
    {
        $this->get(route('turma.show', array_merge(['turma' => $this->turma], $this->filtros())))
            ->assertOk()
            ->assertViewHas('ordenarPorEmprestimos', true)
            ->assertViewHas('turma', function (Turma $turma) {
                return $turma->alunos->pluck('nome')->all() === ['Ana', 'Bruno']
                    && (int) $turma->alunos[0]->emprestimos_periodo === 3
                    && (int) $turma->alunos[1]->emprestimos_periodo === 2;
            });
    }

    public function test_paginas_mostram_o_filtro_e_o_link_do_relatorio_preserva_os_parametros(): void
    {
        $this->get(route('aluno.index', $this->filtros()))
            ->assertOk()
            ->assertSee('Alunos com mais empréstimos devolvidos')
            ->assertSee('Devolvidos no período')
            ->assertSee('Emitir relatório filtrado')
            ->assertSee('data_inicio=2026-01-01', false)
            ->assertSee('data_fim=2026-01-31', false)
            ->assertSee('ordenar=emprestimos', false);

        $this->get(route('turma.show', array_merge(['turma' => $this->turma], $this->filtros())))
            ->assertOk()
            ->assertSee('Alunos com mais empréstimos devolvidos')
            ->assertSee('Devolvidos no período')
            ->assertSee('Emitir relatório filtrado')
            ->assertSee('data_inicio=2026-01-01', false)
            ->assertSee('data_fim=2026-01-31', false)
            ->assertSee('ordenar=emprestimos', false);
    }

    public function test_relatorio_recebe_o_filtro_e_a_contagem_do_periodo(): void
    {
        $dadosPdf = null;

        View::composer('aluno.pdf', function ($view) use (&$dadosPdf) {
            $dadosPdf = $view->getData();
        });

        $this->get(route('aluno.pdfGeral', $this->filtros()))->assertOk();

        $this->assertNotNull($dadosPdf);
        $this->assertTrue($dadosPdf['ordenarPorEmprestimos']);
        $this->assertSame('2026-01-01', $dadosPdf['dataInicio']);
        $this->assertSame('2026-01-31', $dadosPdf['dataFim']);
        $this->assertSame(['Ana', 'Bruno'], $dadosPdf['alunos']->pluck('nome')->all());
        $this->assertSame([3, 2], $dadosPdf['alunos']->pluck('emprestimos_periodo')->map(fn ($total) => (int) $total)->all());
    }

    public function test_relatorio_da_turma_recebe_o_filtro_e_a_contagem_do_periodo(): void
    {
        $dadosPdf = null;

        View::composer('aluno.pdf', function ($view) use (&$dadosPdf) {
            $dadosPdf = $view->getData();
        });

        $this->get(route('aluno.pdf', array_merge(['turma' => $this->turma], $this->filtros())))
            ->assertOk();

        $this->assertNotNull($dadosPdf);
        $this->assertTrue($dadosPdf['ordenarPorEmprestimos']);
        $this->assertSame(['Ana', 'Bruno'], $dadosPdf['alunos']->pluck('nome')->all());
        $this->assertSame([3, 2], $dadosPdf['alunos']->pluck('emprestimos_periodo')->map(fn ($total) => (int) $total)->all());
    }

    public function test_relatorio_mostra_coluna_e_periodo_quando_filtrado(): void
    {
        $ana = $this->alunos['ana'];
        $ana->setAttribute('emprestimos_total', 5);
        $ana->setAttribute('devolucoes_total', 3);
        $ana->setAttribute('emprestimos_periodo', 3);

        $html = view('aluno.pdf', [
            'alunos' => collect([$ana]),
            'dataInicio' => '2026-01-01',
            'dataFim' => '2026-01-31',
            'ordenarPorEmprestimos' => true,
        ])->render();

        $this->assertStringContainsString('Mais empréstimos devolvidos', $html);
        $this->assertStringContainsString('Devolvidos no período', $html);
        $this->assertStringContainsString('01/01/2026', $html);
        $this->assertStringContainsString('31/01/2026', $html);
    }

    public function test_sem_filtro_a_listagem_continua_em_ordem_alfabetica(): void
    {
        $this->get(route('aluno.index'))
            ->assertOk()
            ->assertViewHas('ordenarPorEmprestimos', false)
            ->assertViewHas('alunos', fn ($alunos) => $alunos->pluck('nome')->all() === ['Ana', 'Bruno', 'Carla', 'Diego']);
    }

    public function test_data_final_anterior_a_inicial_retorna_erro_de_validacao(): void
    {
        $this->get(route('aluno.index', [
            'ordenar' => 'emprestimos',
            'data_inicio' => '2026-01-31',
            'data_fim' => '2026-01-01',
        ]))->assertSessionHasErrors('data_fim');
    }
}
