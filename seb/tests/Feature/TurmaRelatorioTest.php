<?php

namespace Tests\Feature;

use App\Models\Turma;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TurmaRelatorioTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(): User
    {
        $user = User::create([
            'name' => 'Usuário Relatório',
            'email' => 'relatorio'.uniqid().'@example.com',
            'password' => 'senha-segura',
        ]);

        $user->markEmailAsVerified();

        $this->actingAs($user);

        return $user;
    }

    public function test_relatorio_de_turmas_mostra_o_nivel_por_extenso(): void
    {
        $this->usuario();

        $turmas = collect([
            Turma::create([
                'nome_turma' => 'Turma Fundamental I',
                'turno_turma' => 'manha',
                'ano_turma' => 'fundamentali',
            ]),
            Turma::create([
                'nome_turma' => 'Turma Fundamental II',
                'turno_turma' => 'tarde',
                'ano_turma' => 'fundamentalii',
            ]),
            Turma::create([
                'nome_turma' => 'Turma Ensino Médio',
                'turno_turma' => 'noite',
                'ano_turma' => 'em',
            ]),
        ]);

        $html = view('turma.pdf', ['turmas' => $turmas])->render();

        $this->assertStringContainsString('<td>Fundamental I</td>', $html);
        $this->assertStringContainsString('<td>Fundamental II</td>', $html);
        $this->assertStringContainsString('<td>Ensino Médio</td>', $html);
        $this->assertStringNotContainsString('<td>Em</td>', $html);
    }
}
