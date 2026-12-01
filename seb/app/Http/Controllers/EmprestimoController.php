<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Emprestimo;
use App\Models\Livro;
use App\Notifications\EmprestimoDevolvido;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class EmprestimoController extends Controller
{
    /**
     * Lista os empréstimos do usuário logado (o global scope do model já filtra).
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Emprestimo::class);

        $request->validate([
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
        ]);

        $dataInicio = $request->input('data_inicio');
        $dataFim = $request->input('data_fim');

        $emprestimo = $this->consultaEmprestimos($dataInicio, $dataFim)
            ->paginate(15)
            ->withQueryString();

        $devolvidos = Emprestimo::whereNotNull('data_devolucao')->count();

        return view('emprestimo.index', compact('emprestimo', 'devolvidos', 'dataInicio', 'dataFim'));
    }

    /**
     * Gera o relatório de empréstimos respeitando o período filtrado na tela.
     */
    public function gerarPDF(Request $request)
    {
        $this->authorize('viewAny', Emprestimo::class);

        $request->validate([
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
        ]);

        $dataInicio = $request->input('data_inicio');
        $dataFim = $request->input('data_fim');

        $emprestimos = $this->consultaEmprestimos($dataInicio, $dataFim)->get();

        $pdf = Pdf::loadView('emprestimo.pdf', compact('emprestimos', 'dataInicio', 'dataFim'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('relatorio_emprestimos.pdf');
    }

    /**
     * Consulta base compartilhada entre a listagem e o relatório.
     */
    private function consultaEmprestimos(?string $dataInicio, ?string $dataFim): Builder
    {
        return Emprestimo::with(['aluno.turma', 'livro'])
            ->when($dataInicio, fn ($query, $data) => $query->whereDate('data_emprestimo', '>=', $data))
            ->when($dataFim, fn ($query, $data) => $query->whereDate('data_emprestimo', '<=', $data))
            ->orderByRaw('CASE WHEN data_devolucao IS NULL THEN 0 ELSE 1 END')
            ->orderBy('data_devolucao_prevista');
    }

    /**
     * Registra um novo empréstimo.
     */
    public function store(Request $request)
    {
        $dados = $request->validate([
            'aluno_id' => ['required', 'integer', Rule::exists('alunos', 'id')->whereNull('deleted_at')],
            'livro_id' => ['required', 'integer', Rule::exists('livros', 'id')->whereNull('deleted_at')],
            'dias_prazo' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        $aluno = Aluno::findOrFail($dados['aluno_id']);

        $this->authorize('create', [Emprestimo::class, $aluno]);

        if ($aluno->temAtraso() && ! $request->boolean('confirmado')) {
            $mensagem = 'Este aluno possui empréstimo em atraso. Confirme para realizar um novo empréstimo.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $mensagem], 422);
            }

            return redirect()->route('emprestimo.index')
                ->with('error', $mensagem)
                ->withInput();
        }

        $emprestimo = null;

        DB::transaction(function () use ($aluno, $dados, &$emprestimo) {
            $livro = Livro::lockForUpdate()->findOrFail($dados['livro_id']);

            if ($livro->estoque <= 0) {
                throw ValidationException::withMessages([
                    'livro_id' => 'Este livro está indisponível: não há exemplares em estoque.',
                ]);
            }

            $emprestimo = Emprestimo::create([
                'aluno_id' => $aluno->id,
                'livro_id' => $livro->id,
                'data_emprestimo' => today(),
                'data_devolucao_prevista' => today()->addDays((int) $dados['dias_prazo']),
            ]);

            $livro->decrement('estoque');
            $livro->increment('emprestimos_ativos');
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Empréstimo realizado com sucesso!',
                'emprestimo_id' => $emprestimo->id,
                'nota_url' => route('emprestimo.nota', $emprestimo),
            ]);
        }

        // A nota é gerada automaticamente na tela de consulta.
        return redirect()->route('emprestimo.index')
            ->with('success', 'Empréstimo realizado com sucesso! A nota do empréstimo foi gerada.')
            ->with('nota_emprestimo_id', $emprestimo->id);
    }

    /**
     * Gera a nota (comprovante) do empréstimo para impressão.
     */
    public function nota(Request $request, Emprestimo $emprestimo)
    {
        $this->authorize('view', $emprestimo);

        $emprestimo->load(['aluno.turma', 'livro']);

        $pdf = Pdf::loadView('emprestimo.nota', compact('emprestimo'));
        $pdf->setPaper('a4', 'portrait');

        $arquivo = 'nota_emprestimo_'.$emprestimo->id.'.pdf';

        // Listagem: abre para impressão. Pós-cadastro: baixa o arquivo.
        return $request->boolean('download')
            ? $pdf->download($arquivo)
            : $pdf->stream($arquivo);
    }

    public function devolver(Request $request, Emprestimo $emprestimo)
    {
        $this->authorize('update', $emprestimo);

        if ($emprestimo->data_devolucao) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Este livro já foi devolvido.'], 422);
            }

            return redirect()->route('emprestimo.index')->with('error', 'Este livro já foi devolvido.');
        }

        $registrada = DB::transaction(function () use ($emprestimo) {
            $emprestimo = Emprestimo::lockForUpdate()->findOrFail($emprestimo->id);

            if ($emprestimo->data_devolucao) {
                return false;
            }

            $livro = $emprestimo->livro()->lockForUpdate()->first();

            $emprestimo->update(['data_devolucao' => today()]);

            if ($livro) {
                $livro->increment('estoque');
                $livro->forceFill([
                    'emprestimos_ativos' => max(0, (int) $livro->emprestimos_ativos - 1),
                ])->save();
            }

            return true;
        });

        if ($registrada) {
            $atualizado = $emprestimo->fresh(['aluno.turma.user', 'livro']);

            if ($atualizado) {
                $this->notificarDevolucao($atualizado);
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Devolução registrada com sucesso!']);
        }

        return redirect()->route('emprestimo.index')->with('success', 'Devolução registrada com sucesso!');
    }

    /**
     * Envia ao usuário o e-mail confirmando a devolução. Uma falha no envio
     * não deve impedir que a devolução já registrada seja confirmada na tela.
     */
    private function notificarDevolucao(?Emprestimo $emprestimo): void
    {
        $usuario = $emprestimo?->usuario();

        if (! $usuario) {
            return;
        }

        try {
            $usuario->notify(new EmprestimoDevolvido($emprestimo));
        } catch (Throwable $e) {
            Log::warning('Falha ao enviar notificação de devolução do empréstimo.', [
                'emprestimo_id' => $emprestimo->id,
                'erro' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Exclui um registro de devolução (não altera estoque).
     */
    public function destroy(Emprestimo $emprestimo)
    {
        $this->authorize('delete', $emprestimo);

        if (! $emprestimo->data_devolucao) {
            return redirect()->route('emprestimo.index')
                ->with('error', 'Só é possível excluir empréstimos já devolvidos.');
        }

        $emprestimo->delete();

        return redirect()->route('emprestimo.index')
            ->with('success', 'Registro de devolução excluído com sucesso!');
    }

    /**
     * Exclui todo o histórico de devoluções do usuário logado.
     */
    public function destroyDevolvidos()
    {
        $this->authorize('viewAny', Emprestimo::class);

        $quantidade = Emprestimo::whereNotNull('data_devolucao')->delete();

        return redirect()->route('emprestimo.index')
            ->with('success', "{$quantidade} registro(s) de devolução excluído(s).");
    }

    /**
     * Exclui um empréstimo já devolvido.
     */
    public function destroy(Request $request, Emprestimo $emprestimo)
    {
        $this->authorize('delete', $emprestimo);

        if (! $emprestimo->data_devolucao) {
            $mensagem = 'Só é possível excluir empréstimos já devolvidos.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $mensagem], 422);
            }

            return back()->with('error', $mensagem);
        }

        $emprestimo->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Empréstimo excluído com sucesso!']);
        }

        return back()->with('success', 'Empréstimo excluído com sucesso!');
    }

    /**
     * Exclui todo o histórico de empréstimos devolvidos.
     */
    public function destroyDevolvidos(Request $request)
    {
        $this->authorize('viewAny', Emprestimo::class);

        $total = Emprestimo::whereNotNull('data_devolucao')->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => "Histórico excluído ({$total} registros)."]);
        }

        return redirect()->route('emprestimo.index')
            ->with('success', "Histórico excluído ({$total} registros).");
    }

    /**
     * Notifica sobre a devolução sem nunca impedir que ela seja concluída.
     */
    private function notificarDevolucao(Emprestimo $emprestimo): void
    {
        try {
            $usuario = $emprestimo->aluno?->turma?->user;

            if ($usuario) {
                $usuario->notify(new EmprestimoDevolvido($emprestimo));
            }
        } catch (Throwable $e) {
            Log::warning('Falha ao notificar devolução: '.$e->getMessage());
        }
    }
}
