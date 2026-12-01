<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use App\Support\Barcode;
use App\Support\ImagemStorage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Throwable;

class LivroController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search_livros');

        $livros = $this->livrosOrdenados($request);

        return view('livro.index', compact('livros', 'search'));
    }

    public function show(Livro $livro)
    {
        $emprestimosAtivos = $livro->emprestimo()->ativos()->count();

        return view('livro.show', compact('livro', 'emprestimosAtivos'));
    }

    public function atualizarObservacao(Request $request, Livro $livro)
    {
        $dados = $request->validate([
            'observacao' => ['nullable', 'string', 'max:2000'],
        ], [
            'observacao.string' => 'A observação deve ser um texto válido.',
            'observacao.max' => 'A observação deve ter no máximo 2000 caracteres.',
        ]);

        $livro->update($dados);

        return redirect()->route('livro.show', $livro)
            ->with('success', 'Observação salva com sucesso!');
    }

    public function store(Request $request)
    {
        $dados = $request->validate($this->rules(), $this->messages());

        unset($dados['capa']);

        if ($request->hasFile('capa')) {
            try {
                $dados['capa_url'] = ImagemStorage::salvar($request->file('capa'), 'capas');
            } catch (Throwable $e) {
                report($e);

                return back()->withInput()->withErrors([
                    'capa' => 'Não foi possível enviar a capa. Tente novamente.',
                ]);
            }
        }

        $livro = Livro::create($dados);

        // A etiqueta é baixada automaticamente na listagem, como acontece
        // com a nota do empréstimo recém-registrado.
        return redirect()->route('livro.index')
            ->with('success', 'Livro cadastrado com sucesso! A etiqueta do código de barras foi gerada.')
            ->with('codigo_barras_livro_id', $livro->id);
    }

    public function update(Request $request, Livro $livro)
    {
        $dados = $request->validate($this->rules($livro), $this->messages());

        unset($dados['capa']);

        $capaAnterior = $livro->getRawOriginal('capa_url');

        if ($request->hasFile('capa')) {
            try {
                $dados['capa_url'] = ImagemStorage::salvar($request->file('capa'), 'capas');
            } catch (Throwable $e) {
                report($e);

                return back()->withInput()->withErrors([
                    'capa' => 'Não foi possível enviar a capa. Tente novamente.',
                ]);
            }
        }

        $livro->update($dados);

        // Só apaga o arquivo antigo depois que o novo caminho foi salvo.
        if (isset($dados['capa_url'])) {
            ImagemStorage::remover($capaAnterior);
        }

        return redirect()->route('livro.index')->with('success', 'Livro atualizado com sucesso!');
    }

    public function destroy(Livro $livro)
    {
        // O global scope de Emprestimo limita a consulta aos empréstimos dos
        // alunos do usuário logado. Empréstimos de outros usuários não podem
        // impedir a remoção: o livro é compartilhado e o soft delete mantém o
        // histórico deles acessível (as relações usam withTrashed).
        if ($livro->emprestimo()->ativos()->exists()) {
            return redirect()->route('livro.index')
                ->with('error', 'Este livro possui empréstimo ativo para um dos seus alunos e não pode ser removido.');
        }

        // Avisa quando ainda existem empréstimos ativos de outros usuários.
        $outrosAtivos = $livro->emprestimo()
            ->withoutGlobalScope('user_turmas')
            ->ativos()
            ->exists();

        $capa = $livro->getRawOriginal('capa_url');

        $livro->delete();

        ImagemStorage::remover($capa);

        return redirect()->route('livro.index')->with(
            'success',
            $outrosAtivos
                ? 'Livro removido do seu acervo. Outros usuários ainda possuem empréstimos ativos deste livro.'
                : 'Livro removido com sucesso!'
        );
    }

    public function gerarPDF(Request $request)
    {
        $livros = $this->livrosOrdenados($request);
        $pdf = Pdf::loadView('livro.pdf', compact('livros'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('relatorio_livros.pdf');
    }

    /**
     * Gera a etiqueta com o código de barras do livro para impressão.
     */
    public function codigoBarras(Request $request, Livro $livro)
    {
        $barcode = Barcode::code128Svg((string) $livro->codigo);

        $pdf = Pdf::loadView('livro.codigo-barras', compact('livro', 'barcode'));
        $pdf->setPaper('a4', 'portrait');

        $arquivo = 'codigo_barras_livro_'.$livro->id.'.pdf';

        // Listagem: abre para impressão. Pós-cadastro: baixa o arquivo.
        return $request->boolean('download')
            ? $pdf->download($arquivo)
            : $pdf->stream($arquivo);
    }

    private function livrosOrdenados(Request $request): Collection
    {
        $search = $request->input('search_livros');

        return Livro::query()
            ->withCount([
                'emprestimo as emprestimos_ativos_atuais' => fn ($query) => $query->whereNull('data_devolucao'),
            ])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereLike('titulo', "%{$search}%", caseSensitive: false)
                        ->orWhereLike('autor', "%{$search}%", caseSensitive: false)
                        ->orWhereRaw('CAST(codigo AS TEXT) LIKE ?', ["%{$search}%"])
                        ->orWhereRaw('CAST(ano_publicacao AS TEXT) LIKE ?', ["%{$search}%"]);
                });
            })
            ->get()
            ->sortBy('codigo', SORT_NATURAL)
            ->values();
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(?Livro $livro = null): array
    {
        return [
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'ano_publicacao' => 'required|integer|min:1|max:2100',
            'codigo' => [
                'required',
                'string',
                'max:6',
                'regex:/^\d+$/',
                Rule::unique('livros', 'codigo')->ignore($livro),
            ],
            'capa_url' => ['nullable', 'url', 'max:2048'],
            'capa' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'estoque' => 'required|integer|min:0',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'capa_url.url' => 'Informe uma URL válida para a capa.',
            'capa.image' => 'Envie um arquivo de imagem válido para a capa.',
            'capa.mimes' => 'A capa deve ser JPG, PNG ou WebP.',
            'capa.max' => 'A capa deve ter no máximo 2 MB.',
        ];
    }
}
