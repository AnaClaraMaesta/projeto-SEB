<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Turma;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlunoController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Aluno::class);

        $filtros = $this->validarFiltros($request);

        $turmas = Turma::orderBy('nome_turma')->get();

        return view('aluno.index', [
            'alunos' => $this->consultaAlunos($filtros)->get(),
            'search' => $filtros['search'],
            'ordem' => $filtros['ordem'],
            'turmaId' => $filtros['turma_id'],
            'turmasFiltro' => $turmas,
        ]);
    }

    public function store(Request $request, Turma $turma)
    {
        $this->authorize('create', [Aluno::class, $turma]);

        $dados = $this->validatedData($request);

        $turma->alunos()->create($dados);

        return redirect()
            ->back(302, [], route('aluno.index'))
            ->with('success', 'Aluno cadastrado!');
    }

    public function update(Request $request, Turma $turma, Aluno $aluno)
    {
        abort_unless((int) $aluno->turma_id === (int) $turma->id, 404);

        $this->authorize('update', $aluno);

        $dados = $this->validatedData($request, false);

        $aluno->update($dados);

        return redirect()
            ->back(302, [], route('aluno.index'))
            ->with('success', 'Aluno atualizado com sucesso!');
    }

    public function destroy(Turma $turma, Aluno $aluno)
    {
        abort_unless((int) $aluno->turma_id === (int) $turma->id, 404);

        $this->authorize('delete', $aluno);

        if ($aluno->emprestimo()->whereNull('data_devolucao')->exists()) {
            return redirect()
                ->back(302, [], route('aluno.index'))
                ->with('error', 'Este aluno possui empréstimo em aberto e não pode ser excluído.');
        }

        $aluno->delete();

        return redirect()
            ->back(302, [], route('aluno.index'))
            ->with('success', 'Aluno removido!');
    }

    public function gerarPDF(Request $request, Turma $turma)
    {
        $this->authorize('view', $turma);

        $filtros = $this->validarFiltros($request);

        $alunos = $this->consultaAlunosDaTurma($turma, $filtros)->get();

        $pdf = Pdf::loadView('aluno.pdf', [
            'alunos' => $alunos,
            'turma' => $turma,
            'filtros' => $this->descricaoFiltros($filtros),
        ]);
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('alunos_'.$turma->nome_turma.'.pdf');
    }

    public function gerarPdfGeral(Request $request)
    {
        $this->authorize('viewAny', Aluno::class);

        $filtros = $this->validarFiltros($request);

        $alunos = $this->consultaAlunos($filtros)
            ->whereHas('turma')
            ->get();

        $descricaoFiltros = $this->descricaoFiltros($filtros);

        if ($filtros['turma_id']) {
            $turmaFiltro = Turma::find($filtros['turma_id']);

            if ($turmaFiltro) {
                $descricaoFiltros = ['Turma' => $turmaFiltro->nome_turma] + $descricaoFiltros;
            }
        }

        $pdf = Pdf::loadView('aluno.pdf', [
            'alunos' => $alunos,
            'filtros' => $descricaoFiltros,
        ]);
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('alunos_geral.pdf');
    }

    private function validarFiltros(Request $request): array
    {
        $dados = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'ordem' => ['nullable', 'in:asc,desc'],
            'turma_id' => [
                'nullable',
                'integer',
                Rule::exists('turmas', 'id')
                    ->where('user_id', $request->user()->id)
                    ->whereNull('deleted_at'),
            ],
        ]);

        return [
            'search' => $dados['search'] ?? null,
            'ordem' => $dados['ordem'] ?? null,
            'turma_id' => $dados['turma_id'] ?? null,
        ];
    }

    private function consultaAlunos(array $filtros): Builder
    {
        return $this->aplicarFiltros(
            Aluno::with(['turma', 'emprestimoAtivo.livro', 'livro'])->comEmprestimos(),
            $filtros
        );
    }

    private function consultaAlunosDaTurma(Turma $turma, array $filtros): Builder
    {
        $filtros['turma_id'] = null;

        return $this->aplicarFiltros(
            Aluno::where('turma_id', $turma->id)
                ->with(['turma', 'emprestimoAtivo.livro', 'livro'])
                ->comEmprestimos(),
            $filtros
        );
    }

    private function aplicarFiltros(Builder $query, array $filtros): Builder
    {
        return $query
            ->when($filtros['turma_id'], fn ($query, $turmaId) => $query->where('turma_id', $turmaId))
            ->when(
                filled($filtros['search']),
                fn ($query) => $query->whereLike('nome', '%'.$filtros['search'].'%', caseSensitive: false)
            )
            ->when(
                $filtros['ordem'],
                fn ($query, $ordem) => $query->orderBy('emprestimos_total', $ordem)
            )
            ->orderBy('nome');
    }

    private function descricaoFiltros(array $filtros): array
    {
        return array_filter([
            'Busca' => $filtros['search'],
            'Ordenação' => match ($filtros['ordem']) {
                'asc' => 'empréstimos em ordem crescente',
                'desc' => 'empréstimos em ordem decrescente',
                default => null,
            },
        ], fn ($valor) => filled($valor));
    }

    private function validatedData(Request $request, bool $contatoObrigatorio = true): array
    {
        if ($request->has('contato')) {
            $request->merge([
                'contato' => $this->normalizarContato($request->input('contato')),
            ]);
        }

        $contato = (string) $request->input('contato');

        $regrasContato = ! $contatoObrigatorio && $contato === ''
            ? ['nullable']
            : $this->regrasContato($contato);

        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'contato' => $regrasContato,
            'livro_id' => ['nullable', 'integer', Rule::exists('livros', 'id')->whereNull('deleted_at')],
            'data_emprestimo' => 'nullable|date',
            'data_devolucao' => 'nullable|date',
            'data_devolucao_prevista' => 'nullable|date',
            'status' => ['nullable', 'in:Sem emprestimo,No prazo,Atrasado'],
        ], [
            'contato.required' => 'Informe um telefone ou e-mail de contato.',
            'contato.email' => 'Informe um e-mail válido, como nome@exemplo.com.',
            'contato.regex' => 'Informe um e-mail válido ou um telefone com DDD (10 ou 11 dígitos).',
            'contato.max' => 'O contato deve ter no máximo 255 caracteres.',
        ]);

        if (blank($dados['contato'] ?? null)) {
            unset($dados['contato']);
        }

        return $dados;
    }

    private function ehEmail(string $valor): bool
    {
        return (bool) preg_match('/[a-zA-Z@]/', $valor);
    }

    private function normalizarContato(?string $valor): ?string
    {
        if ($valor === null) {
            return null;
        }

        return $this->ehEmail($valor)
            ? mb_strtolower(preg_replace('/\s+/', '', $valor))
            : preg_replace('/\D/', '', $valor);
    }

    private function regrasContato(string $contato): array
    {
        if ($this->ehEmail($contato)) {
            return [
                'required',
                'string',
                'max:255',
                'email:rfc',
                'regex:/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/',
            ];
        }

        return ['required', 'string', 'regex:/^\d{10,11}$/'];
    }
}
