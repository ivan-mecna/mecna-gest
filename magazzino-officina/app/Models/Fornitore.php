<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fornitore extends Model
{
    protected $table = 'fornitori';

    protected $fillable = [
        'nome',
        'contatto',
        'email',
        'telefono',
        'note',
    ];

    public function articoli(): BelongsToMany
    {
        return $this->belongsToMany(Articolo::class, 'articolo_fornitore', 'id_fornitore', 'id_articolo')
                    ->withPivot(['codice_fornitore', 'prezzo', 'data_offerta', 'principale', 'note'])
                    ->withTimestamps();
    }

    public function storicoPrezzi(): HasMany
    {
        return $this->hasMany(StoricoPrezzi::class, 'id_fornitore');
    }
}
