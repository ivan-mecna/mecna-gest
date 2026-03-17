<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $table = 'categorie';

    protected $fillable = [
        'nome',
        'slug',
        'tipo',
        'colore',
        'soglia_attiva',
        'note',
    ];

    protected $casts = [
        'soglia_attiva' => 'boolean',
    ];

    public function articoli(): HasMany
    {
        return $this->hasMany(Articolo::class, 'id_categoria');
    }
}
