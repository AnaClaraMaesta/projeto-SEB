<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Aluno extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nome',
        'contato',
        'turma_id',
        'livro_id',
        'data_emprestimo',
        'data_devolucao',
        'data_devolucao_prevista',
        'status',
    ];

    protected $casts = [
        'livro_id' => 'integer',
        'data_emprestimo' => 'date',
        'data_devolucao' => 'date',
        'data_devolucao_prevista' => 'date',
    ];

    protected static function booted()
    {
        static::addGlobalScope('user_turmas', function (Builder $builder) {
            if (Auth::check() && Auth::user()) {
                // Filtra alunos cujas turmas pertencem ao usuário logado
                $builder->whereHas('turma', function ($query) {
                    $query->where('user_id', Auth::id());
                });
            }
        });
    }

    public function turma(): BelongsTo
    {
        return $this->belongsTo(Turma::class, 'turma_id');
    }

    /**
     * Livro gravado diretamente no aluno (dados legados/manuais).
     */
    public function livro(): BelongsTo
    {
        return $this->belongsTo(Livro::class)->withTrashed();
    }

    public function emprestimo(): HasMany
    {
        return $this->hasMany(Emprestimo::class);
    }

    /**
     * Empréstimo em aberto mais recente do aluno.
     */
    public function emprestimoAtivo(): HasOne
    {
        return $this->hasOne(Emprestimo::class)
            ->whereNull('data_devolucao')
            ->latestOfMany();
    }

    /**
     * O status exibido prioriza o empréstimo em aberto e ignora a coluna
     * legada quando não existe empréstimo ativo.
     */
    protected function status(): Attribute
    {
        return Attribute::make(
            get: function () {
                $emprestimo = $this->emprestimoAtivo;

                if (! $emprestimo) {
                    return 'Sem emprestimo';
                }

                if ($emprestimo->data_devolucao_prevista?->lt(today())) {
                    return 'Atrasado';
                }

                return 'No prazo';
            }
        );
    }

    /**
     * Rótulo amigável do status exibido nas telas e relatórios.
     *
     * Usa o mesmo cálculo de statusEmprestimo() para que a listagem, os
     * detalhes da turma e os relatórios nunca fiquem divergentes.
     */
    protected function statusLabel(): Attribute
    {
        return Attribute::make(
<<<<<<< HEAD
            get: fn () => match ($this->status_emprestimo) {
                'No prazo' => 'Empréstimo ativo',
                'Atrasado' => 'Atrasado',
                default => 'Sem empréstimo',
=======
            get: function () {
                if ($this->status === 'Sem emprestimo') {
                    return 'Sem empréstimo';
                }

                if ($this->status === 'Atrasado') {
                    return 'Em atraso';
                }

                return $this->status;
>>>>>>> 958bf63b4bf321af49f0ceeb275750514f8e8a42
            }
        );
    }

    /**
     * Verifica se o aluno possui algum empréstimo ativo já vencido.
     */
    public function temAtraso(): bool
    {
        return $this->emprestimo()
            ->whereNull('data_devolucao')
            ->whereDate('data_devolucao_prevista', '<', today())
            ->exists();
    }

    /**
     * Carrega as contagens e os empréstimos ativos de cada aluno (evita N+1).
     */
    public function scopeComEmprestimos(Builder $query): Builder
    {
        return $query
            ->withCount([
                'emprestimo as emprestimos_total',
                'emprestimo as devolucoes_total' => fn ($q) => $q->whereNotNull('data_devolucao'),
            ])
            ->with(['emprestimo' => fn ($q) => $q->whereNull('data_devolucao')->with('livro')]);
    }

    /**
     * Filtra e ordena os alunos pelos empréstimos já devolvidos no período.
     *
     * Empréstimos em aberto não entram na contagem. A data considerada é a
     * da devolução, pois é quando o empréstimo passa a fazer parte do histórico.
     * Devoluções em atraso também são contabilizadas.
     */
    public function scopeMaisEmprestimosDevolvidosNoPeriodo(
        Builder $query,
        ?string $dataInicio = null,
        ?string $dataFim = null
    ): Builder {
        $devolvidosNoPeriodo = function (Builder $query) use ($dataInicio, $dataFim): void {
            $query->whereNotNull('data_devolucao')
                ->when($dataInicio, fn (Builder $query, $data) => $query->whereDate('data_devolucao', '>=', $data))
                ->when($dataFim, fn (Builder $query, $data) => $query->whereDate('data_devolucao', '<=', $data));
        };

        return $query
            ->whereHas('emprestimo', $devolvidosNoPeriodo)
            ->withCount(['emprestimo as emprestimos_periodo' => $devolvidosNoPeriodo])
            ->orderByDesc('emprestimos_periodo')
            ->orderBy('nome');
    }

    /**
     * Status calculado a partir da tabela emprestimo (não usa a coluna legada alunos.status).
     */
    protected function statusEmprestimo(): Attribute
    {
        return Attribute::make(
            get: function () {
                $ativos = $this->relationLoaded('emprestimo')
                    ? $this->emprestimo->whereNull('data_devolucao')
                    : $this->emprestimo()->whereNull('data_devolucao')->get();

                if ($ativos->isEmpty()) {
                    return 'Sem empréstimo';
                }

                if ($ativos->contains(fn (Emprestimo $item) => $item->data_devolucao_prevista?->lt(today()))) {
                    return 'Em atraso';
                }

                return 'No prazo';
            }
        );
    }
}
