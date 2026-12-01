<?php

namespace Tests\Feature;

use App\Models\Aluno;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlunoRedirecionamentoTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(): User
    {
        $user = User::create([
            'name' => 'Usuário Aluno',
            'email' => 'aluno'.uniqid().'@example.com',
            'password' => 'senha-segura',
        ]);

        $user->markEmailAsVerified();

        $this->actingAs($user);

        return $user;
    }

    private function turma(): Turma
    {
        return Turma::create([
            'nome_turma' => 'Turma Teste',
            'turno_turma' => 'manha',
            'ano_turma' => 'fundamentali',
        ]);
    }

    public function test_criar_aluno_a_partir_da_consulta_retorna_para_a_consulta(): void
    {
        $this->usuario();
        $turma = $this->turma();

        $this->from(route('aluno.index'))
            ->post(route('aluno.store', $turma), [
                'nome' => 'Aluno Novo',
                'contato' => '11999999999',
            ])
            ->assertRedirect(route('aluno.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('alunos', [
            'nome' => 'Aluno Novo',
            'turma_id' => $turma->id,
        ]);
    }

    public function test_editar_aluno_a_partir_da_consulta_retorna_para_a_consulta(): void
    {
        $this->usuario();
        $turma = $this->turma();
        $aluno = $turma->alunos()->create([
            'nome' => 'Aluno Antigo',
            'contato' => '11999999999',
        ]);

        $this->from(route('aluno.index'))
            ->put(route('aluno.update', [$turma, $aluno]), [
                'nome' => 'Aluno Editado',
                'contato' => '11999999999',
            ])
            ->assertRedirect(route('aluno.index'))
            ->assertSessionHas('success');

        $this->assertSame('Aluno Editado', $aluno->fresh()->nome);
    }

    public function test_criar_aluno_a_partir_da_turma_retorna_para_a_turma(): void
    {
        $this->usuario();
        $turma = $this->turma();

        $this->from(route('turma.show', $turma))
            ->post(route('aluno.store', $turma), [
                'nome' => 'Aluno da Turma',
                'contato' => '11999999999',
            ])
            ->assertRedirect(route('turma.show', $turma))
            ->assertSessionHas('success');
    }

    public function test_editar_aluno_a_partir_da_turma_retorna_para_a_turma(): void
    {
        $this->usuario();
        $turma = $this->turma();
        $aluno = $turma->alunos()->create([
            'nome' => 'Aluno Antigo',
            'contato' => '11999999999',
        ]);

        $this->from(route('turma.show', $turma))
            ->put(route('aluno.update', [$turma, $aluno]), [
                'nome' => 'Aluno Editado',
                'contato' => '11999999999',
            ])
            ->assertRedirect(route('turma.show', $turma))
            ->assertSessionHas('success');
    }

    public function test_criar_aluno_sem_pagina_de_origem_usa_a_consulta_como_fallback(): void
    {
        $this->usuario();
        $turma = $this->turma();

        $this->post(route('aluno.store', $turma), [
            'nome' => 'Aluno Sem Origem',
            'contato' => '11999999999',
        ])->assertRedirect(route('aluno.index'));
    }

    public function test_editar_aluno_sem_pagina_de_origem_usa_a_consulta_como_fallback(): void
    {
        $this->usuario();
        $turma = $this->turma();
        $aluno = Aluno::create([
            'turma_id' => $turma->id,
            'nome' => 'Aluno Antigo',
            'contato' => '11999999999',
        ]);

        $this->put(route('aluno.update', [$turma, $aluno]), [
            'nome' => 'Aluno Editado',
            'contato' => '11999999999',
        ])->assertRedirect(route('aluno.index'));
    }
}
