<?php

namespace Tests\Feature;

use App\Models\Turma;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class AlunoFiltroTurmaTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Turma $turmaAlfa;

    private Turma $turmaBeta;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = $this->usuario('Usuário Filtro');

        $this->actingAs($this->user);

        $this->turmaAlfa = $this->turma('Turma Alfa');
        $this->turmaBeta = $this->turma('Turma Beta');

        $this->turmaAlfa->alunos()->create([
            'nome' => 'Aluno Alfa',
            'contato' => '11999990001',
        ]);

        $this->turmaBeta->alunos()->create([
            'nome' => 'Aluno Beta',
            'contato' => '11999990002',
        ]);
    }

    private function usuario(string $nome): User
    {
        $user = User::create([
            'name' => $nome,
            'email' => uniqid('filtro-turma').'@example.com',
            'password' => 'senha-segura',
        ]);

        $user->markEmailAsVerified();

        return $user;
    }

    private function turma(string $nome): Turma
    {
        return Turma::create([
            'nome_turma' => $nome,
            'turno_turma' => 'manha',
            'ano_turma' => 'fundamentali',
        ]);
    }

    public function test_tela_de_alunos_mostra_o_botao_e_as_turmas_do_usuario(): void
    {
        $this->get(route('aluno.index'))
            ->assertOk()
            ->assertSee('Filtrar por turma')
            ->assertSee('Todas as turmas')
            ->assertSee('Turma Alfa')
            ->assertSee('Turma Beta');
    }

    public function test_filtra_a_listagem_pela_turma_selecionada(): void
    {
        $this->get(route('aluno.index', ['turma_id' => $this->turmaAlfa->id]))
            ->assertOk()
            ->assertSee('Aluno Alfa')
            ->assertViewHas('alunos', function ($alunos) {
                return $alunos->count() === 1
                    && $alunos->first()->nome === 'Aluno Alfa';
            })
            ->assertSee('Turma: Turma Alfa')
            ->assertSee('Mostrando apenas alunos da turma');
    }

    public function test_filtro_de_turma_e_preservado_no_relatorio_e_na_ordenacao(): void
    {
        $this->get(route('aluno.index', ['turma_id' => $this->turmaAlfa->id]))
            ->assertOk()
            ->assertSee(route('aluno.pdfGeral', ['turma_id' => $this->turmaAlfa->id]))
            ->assertSee(route('aluno.index', [
                'turma_id' => $this->turmaAlfa->id,
                'ordem' => 'desc',
            ]));
    }

    public function test_tela_de_alunos_nao_exibe_o_filtro_de_periodo(): void
    {
        $this->get(route('aluno.index'))
            ->assertOk()
            ->assertDontSee('Filtrar por período')
            ->assertDontSee('name="data_inicio"', false);
    }

    public function test_rejeita_turma_de_outro_usuario(): void
    {
        $turmaDoOutro = $this->turmaDeOutroUsuario();

        $this->from(route('aluno.index'))
            ->get(route('aluno.index', ['turma_id' => $turmaDoOutro->id]))
            ->assertRedirect(route('aluno.index'))
            ->assertSessionHasErrors('turma_id');
    }

    public function test_relatorio_geral_respeita_o_filtro_de_turma(): void
    {
        $dados = null;

        View::composer('aluno.pdf', function ($view) use (&$dados) {
            $dados = $view->getData();
        });

        $this->get(route('aluno.pdfGeral', ['turma_id' => $this->turmaAlfa->id]))
            ->assertDownload('alunos_geral.pdf');

        $this->assertNotNull($dados);
        $this->assertCount(1, $dados['alunos']);
        $this->assertSame('Aluno Alfa', $dados['alunos']->first()->nome);
        $this->assertSame('Turma Alfa', $dados['filtros']['Turma']);
    }

    public function test_relatorio_geral_rejeita_turma_de_outro_usuario(): void
    {
        $turmaDoOutro = $this->turmaDeOutroUsuario();

        $this->get(route('aluno.pdfGeral', ['turma_id' => $turmaDoOutro->id]))
            ->assertSessionHasErrors('turma_id');
    }

    private function turmaDeOutroUsuario(): Turma
    {
        $outro = $this->usuario('Outro Usuário');

        $this->actingAs($outro);
        $turma = $this->turma('Turma de Outro Usuário');
        $this->actingAs($this->user);

        return $turma;
    }
}
