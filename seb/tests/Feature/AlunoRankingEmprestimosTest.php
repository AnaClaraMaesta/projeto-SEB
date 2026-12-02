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

        // Ana: 5 empréstimos no total, sendo 1 em aberto.
        $this->emprestimo('ana', '2026-01-02', '2026-01-09', '2026-01-09');
        $this->emprestimo('ana', '2026-01-05', '2026-01-12', '2026-01-12');
        $this->emprestimo('ana', '2026-01-10', '2026-01-17', '2026-01-20');
        $this->emprestimo('ana', '2026-01-15', '2026-01-22');
        $this->emprestimo('ana', '2025-12-20', '2025-12-27', '2025-12-27');

        // Bruno: 3 empréstimos no total, sendo 1 em aberto.
        $this->emprestimo('bruno', '2026-01-03', '2026-01-10', '2026-01-10');
        $this->emprestimo('bruno', '2026-01-08', '2026-01-15', '2026-01-25');
        $this->emprestimo('bruno', '2026-01-12', '2026-01-19');

        // Carla: 1 empréstimo em aberto.
        $this->emprestimo('carla', '2026-01-04', '2026-01-11');

        // Diego: 1 empréstimo devolvido.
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

    public function test_sem_filtros_a_listagem_continua_em_ordem_alfabetica(): void
    {
        $this->get(route('aluno.index'))
            ->assertOk()
            ->assertViewHas('ordem', null)
            ->assertViewHas('alunos', fn ($alunos) => $alunos->pluck('nome')->all() === ['Ana', 'Bruno', 'Carla', 'Diego']);
    }

    public function test_coluna_emprestimos_ordena_do_maior_para_o_menor_em_alunos(): void
    {
        $this->get(route('aluno.index', ['ordem' => 'desc']))
            ->assertOk()
            ->assertViewHas('alunos', function ($alunos) {
                return $alunos->pluck('nome')->all() === ['Ana', 'Bruno', 'Carla', 'Diego']
                    && (int) $alunos[0]->emprestimos_total === 5
                    && (int) $alunos[1]->emprestimos_total === 3
                    && (int) $alunos[2]->emprestimos_total === 1
                    && (int) $alunos[3]->emprestimos_total === 1;
            });
    }

    public function test_coluna_emprestimos_ordena_do_maior_para_o_menor_nos_detalhes_da_turma(): void
    {
        $this->get(route('turma.show', ['turma' => $this->turma, 'ordem' => 'desc']))
            ->assertOk()
            ->assertViewHas('turma', function (Turma $turma) {
                return $turma->alunos->pluck('nome')->all() === ['Ana', 'Bruno', 'Carla', 'Diego']
                    && (int) $turma->alunos[0]->emprestimos_total === 5
                    && (int) $turma->alunos[1]->emprestimos_total === 3;
            });
    }

    public function test_coluna_emprestimos_tambem_ordena_do_menor_para_o_maior(): void
    {
        $this->get(route('aluno.index', ['ordem' => 'asc']))
            ->assertOk()
            ->assertViewHas('alunos', fn ($alunos) => $alunos->pluck('nome')->all() === ['Carla', 'Diego', 'Bruno', 'Ana']);
    }

    public function test_busca_filtra_pelo_nome_em_alunos(): void
    {
        $this->get(route('aluno.index', ['search' => 'ana']))
            ->assertOk()
            ->assertViewHas('alunos', fn ($alunos) => $alunos->pluck('nome')->all() === ['Ana'])
            ->assertSee('Buscar aluno pelo nome')
            ->assertSee('Mostrando alunos com');
    }

    public function test_busca_filtra_pelo_nome_nos_detalhes_da_turma(): void
    {
        $this->get(route('turma.show', ['turma' => $this->turma, 'search' => 'CARLA']))
            ->assertOk()
            ->assertViewHas('turma', fn (Turma $turma) => $turma->alunos->pluck('nome')->all() === ['Carla'])
            ->assertSee('Buscar aluno pelo nome')
            ->assertSee('Mostrando alunos com');
    }

    public function test_busca_e_ordenacao_funcionam_juntas(): void
    {
        $this->get(route('aluno.index', ['search' => 'a', 'ordem' => 'desc']))
            ->assertOk()
            ->assertViewHas('alunos', fn ($alunos) => $alunos->pluck('nome')->all() === ['Ana', 'Carla']);
    }

    public function test_paginas_nao_exibem_mais_o_filtro_de_periodo(): void
    {
        foreach ([route('aluno.index'), route('turma.show', $this->turma)] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertDontSee('Filtrar por período')
                ->assertDontSee('name="data_inicio"', false)
                ->assertDontSee('name="data_fim"', false);
        }
    }

    public function test_paginas_mostram_busca_e_o_link_de_ordenacao_da_coluna_emprestimos(): void
    {
        foreach ([route('aluno.index'), route('turma.show', $this->turma)] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('Buscar aluno pelo nome')
                ->assertSee('Empréstimos')
                ->assertSee('ordem=desc', false);
        }
    }

    public function test_relatorios_preservam_busca_e_ordenacao(): void
    {
        $filtros = ['search' => 'Ana', 'ordem' => 'desc'];

        $this->get(route('aluno.index', $filtros))
            ->assertOk()
            ->assertSee('Emitir relatório filtrado')
            ->assertSee(route('aluno.pdfGeral', $filtros));

        $this->get(route('turma.show', array_merge(['turma' => $this->turma], $filtros)))
            ->assertOk()
            ->assertSee('Emitir relatório filtrado')
            ->assertSee(route('aluno.pdf', array_merge(['turma' => $this->turma], $filtros)));
    }

    public function test_relatorio_geral_respeita_busca_e_ordenacao(): void
    {
        $dadosPdf = null;

        View::composer('aluno.pdf', function ($view) use (&$dadosPdf) {
            $dadosPdf = $view->getData();
        });

        $this->get(route('aluno.pdfGeral', ['search' => 'a', 'ordem' => 'desc']))->assertOk();

        $this->assertNotNull($dadosPdf);
        $this->assertSame(['Ana', 'Carla'], $dadosPdf['alunos']->pluck('nome')->all());
        $this->assertSame([5, 1], $dadosPdf['alunos']->pluck('emprestimos_total')->map(fn ($total) => (int) $total)->all());
        $this->assertSame('a', $dadosPdf['filtros']['Busca']);
        $this->assertSame('empréstimos em ordem decrescente', $dadosPdf['filtros']['Ordenação']);
    }

    public function test_relatorio_da_turma_respeita_busca_e_ordenacao(): void
    {
        $dadosPdf = null;

        View::composer('aluno.pdf', function ($view) use (&$dadosPdf) {
            $dadosPdf = $view->getData();
        });

        $this->get(route('aluno.pdf', [
            'turma' => $this->turma,
            'search' => 'a',
            'ordem' => 'desc',
        ]))->assertOk();

        $this->assertNotNull($dadosPdf);
        $this->assertSame(['Ana', 'Carla'], $dadosPdf['alunos']->pluck('nome')->all());
        $this->assertSame('a', $dadosPdf['filtros']['Busca']);
        $this->assertSame('empréstimos em ordem decrescente', $dadosPdf['filtros']['Ordenação']);
    }

    public function test_ordem_invalida_retorna_erro_de_validacao(): void
    {
        $this->get(route('aluno.index', ['ordem' => 'invalida']))
            ->assertSessionHasErrors('ordem');

        $this->get(route('turma.show', ['turma' => $this->turma, 'ordem' => 'invalida']))
            ->assertSessionHasErrors('ordem');
    }
}
