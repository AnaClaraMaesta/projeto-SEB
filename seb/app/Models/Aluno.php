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
     * Telefone formatado como no campo de cadastro do aluno:
     * (44) 9 9999-9999. E-mails são exibidos sem alteração.
     */
    protected function contatoFormatado(): Attribute
    {
        return Attribute::make(
            get: function () {
                $contato = (string) ($this->contato ?? '');

                if ($contato === '' || preg_match('/[a-zA-Z@]/', $contato)) {
                    return $contato;
                }

                $digitos = substr(preg_replace('/\D/', '', $contato), 0, 11);

                if ($digitos === '') {
                    return '';
                }

                if (strlen($digitos) <= 2) {
                    return "({$digitos}";
                }

                $formatado = '('.substr($digitos, 0, 2).') '.substr($digitos, 2, 1);

                if (strlen($digitos) > 3) {
                    $formatado .= ' '.substr($digitos, 3, 4);
                }

                if (strlen($digitos) > 7) {
                    $formatado .= '-'.substr($digitos, 7, 4);
                }

                return $formatado;
            }
        );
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
            get: fn () => match ($this->status_emprestimo) {
                'No prazo' => 'Empréstimo ativo',
                'Atrasado' => 'Atrasado',
                default => 'Sem empréstimo',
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
                    return 'Atrasado';
                }

                return 'No prazo';
            }
        );
    }
}
