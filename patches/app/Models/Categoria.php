<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    use HasFactory;

    protected $table = 'categorie';

    protected $fillable = [
        'nome',
        'tipo',
        'colore',
    ];

    protected function casts(): array
    {
        return [
            'tipo' => 'string',
        ];
    }

    // ─── Relazioni ───────────────────────────────────────────────────────────

    public function articoli(): HasMany
    {
        return $this->hasMany(Articolo::class, 'id_categoria');
    }
}
