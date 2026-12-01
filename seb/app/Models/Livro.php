<?php

namespace App\Models;

use App\Support\ImagemStorage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Livro extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'titulo',
        'autor',
        'ano_publicacao',
        'codigo',
        'capa_url',
        'estoque',
        'observacao',
    ];

    protected function status(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->estoque > 0 ? 'Disponível' : 'Indisponível'
        );
    }

    /**
     * Expõe sempre uma URL pronta para uso. Caminhos relativos são
     * convertidos pelo disco de uploads; URLs antigas são preservadas.
     */
    protected function capaUrl(): Attribute
    {
        return Attribute::make(
            get: fn (?string $valor) => ImagemStorage::url($valor),
        );
    }

    public function emprestimo(): HasMany
    {
        return $this->hasMany(Emprestimo::class);
    }
}
