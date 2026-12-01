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
            'dataInicio' => $filtros['data_inicio'],
            'dataFim' => $filtros['data_fim'],
            'ordem' => $filtros['ordem'],
            'ordenarPorEmprestimos' => $filtros['ordenar'] === 'emprestimos',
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
                ->route('turma.show', $turma)
                ->with('error', 'Este aluno possui empréstimo em aberto e não pode ser excluído.');
        }

        $aluno->delete();

        return redirect()
            ->route('turma.show', $turma)
            ->with('success', 'Aluno removido!');
    }

    public function gerarPDF(Request $request, Turma $turma)
    {
        $this->authorize('view', $turma);

        $filtros = $this->validarFiltros($request);
        $ordenarPorEmprestimos = $filtros['ordenar'] === 'emprestimos';

        $alunos = Aluno::where('turma_id', $turma->id)
            ->with(['turma', 'emprestimoAtivo.livro', 'livro'])
            ->comEmprestimos()
            ->when(
                $ordenarPorEmprestimos,
                fn ($query) => $query->maisEmprestimosDevolvidosNoPeriodo(
                    $filtros['data_inicio'],
                    $filtros['data_fim'],
                ),
                fn ($query) => $query->orderBy('nome'),
            )
            ->get();

        $pdf = Pdf::loadView('aluno.pdf', [
            'alunos' => $alunos,
            'turma' => $turma,
            'dataInicio' => $filtros['data_inicio'],
            'dataFim' => $filtros['data_fim'],
            'ordenarPorEmprestimos' => $ordenarPorEmprestimos,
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

        $descricaoFiltros = [];

        if ($filtros['turma_id']) {
            $turmaFiltro = Turma::find($filtros['turma_id']);

            if ($turmaFiltro) {
                $descricaoFiltros['Turma'] = $turmaFiltro->nome_turma;
            }
        }

        if ($filtros['ordem']) {
            $descricaoFiltros['Ordenação'] = 'empréstimos em ordem '
                .($filtros['ordem'] === 'asc' ? 'crescente' : 'decrescente');
        }

        $pdf = Pdf::loadView('aluno.pdf', [
            'alunos' => $alunos,
            'dataInicio' => $filtros['data_inicio'],
            'dataFim' => $filtros['data_fim'],
            'ordenarPorEmprestimos' => $filtros['ordenar'] === 'emprestimos',
            'filtros' => $descricaoFiltros,
        ]);
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('alunos_geral.pdf');
    }

    private function validarFiltros(Request $request): array
    {
        $dados = $request->validate([
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
            'ordem' => ['nullable', 'in:asc,desc'],
            'ordenar' => ['nullable', 'in:emprestimos'],
            'turma_id' => [
                'nullable',
                'integer',
                Rule::exists('turmas', 'id')
                    ->where('user_id', $request->user()->id)
                    ->whereNull('deleted_at'),
            ],
        ]);

        return [
            'data_inicio' => $dados['data_inicio'] ?? null,
            'data_fim' => $dados['data_fim'] ?? null,
            'ordem' => $dados['ordem'] ?? null,
            'ordenar' => $dados['ordenar'] ?? null,
            'turma_id' => $dados['turma_id'] ?? null,
        ];
    }

    private function consultaAlunos(array $filtros): Builder
    {
        $query = Aluno::with(['turma', 'emprestimoAtivo.livro', 'livro'])
            ->comEmprestimos()
            ->when($filtros['turma_id'], fn ($query, $turmaId) => $query->where('turma_id', $turmaId));

        if ($filtros['ordenar'] === 'emprestimos') {
            return $query->maisEmprestimosDevolvidosNoPeriodo(
                $filtros['data_inicio'],
                $filtros['data_fim'],
            );
        }

        $periodo = fn ($query) => $query
            ->when($filtros['data_inicio'], fn ($q, $data) => $q->whereDate('data_emprestimo', '>=', $data))
            ->when($filtros['data_fim'], fn ($q, $data) => $q->whereDate('data_emprestimo', '<=', $data));

        return $query
            ->withCount(['emprestimo as emprestimos_periodo' => $periodo])
            ->when(
                $filtros['data_inicio'] || $filtros['data_fim'],
                fn ($query) => $query->whereHas('emprestimo', $periodo)
            )
            ->when($filtros['ordem'], fn ($query, $ordem) => $query->orderBy('emprestimos_periodo', $ordem))
            ->orderBy('nome');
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
