<?php

namespace Tests\Feature;

use App\Models\Emprestimo;
use App\Models\Livro;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class EmprestimoRelatorioTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<int, Emprestimo>
     */
    private function cenario(): array
    {
        $user = User::create([
            'name' => 'Usuário Relatório Empréstimo',
            'email' => 'relatorio-emprestimo'.uniqid().'@example.com',
            'password' => 'senha-segura',
        ]);

        $user->markEmailAsVerified();

        $this->actingAs($user);

        $turma = Turma::create([
            'nome_turma' => 'Turma Relatório',
            'turno_turma' => 'manha',
            'ano_turma' => 'fundamentali',
        ]);

        $livro = Livro::create([
            'titulo' => 'Livro Relatório',
            'autor' => 'Autor Relatório',
            'ano_publicacao' => 2024,
            'codigo' => '778899',
            'estoque' => 5,
        ]);

        $inicio = $turma->alunos()->create(['nome' => 'Aluno Início', 'contato' => '11999999991']);
        $meio = $turma->alunos()->create(['nome' => 'Aluno Meio', 'contato' => '11999999992']);
        $fim = $turma->alunos()->create(['nome' => 'Aluno Fim', 'contato' => '11999999993']);

        return [
            Emprestimo::create([
                'aluno_id' => $inicio->id,
                'livro_id' => $livro->id,
                'data_emprestimo' => '2026-11-01',
                'data_devolucao_prevista' => '2026-11-08',
            ]),
            Emprestimo::create([
                'aluno_id' => $meio->id,
                'livro_id' => $livro->id,
                'data_emprestimo' => '2026-11-10',
                'data_devolucao_prevista' => '2026-11-17',
            ]),
            Emprestimo::create([
                'aluno_id' => $fim->id,
                'livro_id' => $livro->id,
                'data_emprestimo' => '2026-11-20',
                'data_devolucao_prevista' => '2026-11-27',
            ]),
        ];
    }

    public function test_pagina_de_emprestimos_mostra_o_link_do_relatorio_com_o_periodo(): void
    {
        $this->cenario();

        $this->get(route('emprestimo.index', [
            'data_inicio' => '2026-11-05',
            'data_fim' => '2026-11-15',
        ]))
            ->assertOk()
            ->assertSee('Emitir relatório')
            ->assertSee(route('emprestimo.pdf', [
                'data_inicio' => '2026-11-05',
                'data_fim' => '2026-11-15',
            ]));
    }

    public function test_relatorio_de_emprestimos_baixa_o_pdf_com_todos_os_registros(): void
    {
        $this->cenario();

        $dados = null;
        View::composer('emprestimo.pdf', function ($view) use (&$dados) {
            $dados = $view->getData();
        });

        $this->get(route('emprestimo.pdf'))
            ->assertDownload('relatorio_emprestimos.pdf');

        $this->assertNotNull($dados);
        $this->assertCount(3, $dados['emprestimos']);
        $this->assertNull($dados['dataInicio']);
        $this->assertNull($dados['dataFim']);
    }

    public function test_relatorio_de_emprestimos_respeita_o_periodo(): void
    {
        $emprestimos = $this->cenario();

        $dados = null;
        View::composer('emprestimo.pdf', function ($view) use (&$dados) {
            $dados = $view->getData();
        });

        $this->get(route('emprestimo.pdf', [
            'data_inicio' => '2026-11-05',
            'data_fim' => '2026-11-15',
        ]))->assertDownload('relatorio_emprestimos.pdf');

        $this->assertNotNull($dados);
        $this->assertCount(1, $dados['emprestimos']);
        $this->assertTrue($dados['emprestimos']->first()->is($emprestimos[1]));
    }

    public function test_relatorio_mostra_o_periodo_e_os_rotulos_de_status(): void
    {
        $emprestimos = $this->cenario();

        $emprestimos[0]->update(['data_devolucao' => '2026-11-03']);
        $emprestimos[1]->update(['data_devolucao_prevista' => today()->addDays(7)]);

        $html = view('emprestimo.pdf', [
            'emprestimos' => collect($emprestimos),
            'dataInicio' => '2026-11-01',
            'dataFim' => '2026-11-30',
        ])->render();

        $this->assertStringContainsString('RELATÓRIO DE EMPRÉSTIMOS', $html);
        $this->assertStringContainsString('01/11/2026 até 30/11/2026', $html);
        $this->assertStringContainsString('Empréstimo ativo', $html);
        $this->assertStringContainsString('Atrasado', $html);
        $this->assertStringContainsString('Devolvido', $html);
    }

    public function test_relatorio_com_periodo_invalido_retorna_erro(): void
    {
        $this->cenario();

        $this->get(route('emprestimo.pdf', [
            'data_inicio' => '2026-11-20',
            'data_fim' => '2026-11-10',
        ]))->assertSessionHasErrors('data_fim');
    }
}
