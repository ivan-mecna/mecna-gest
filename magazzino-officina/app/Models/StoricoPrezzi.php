<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoricoPrezzi extends Model
{
    protected $table = 'storico_prezzi';

    protected $fillable = [
        'id_articolo',
        'id_fornitore',
        'prezzo',
        'data',
        'fonte',
        'note',
    ];

    protected $casts = [
        'prezzo' => 'float',
        'data'   => 'date',
    ];

    public function articolo(): BelongsTo
    {
        return $this->belongsTo(Articolo::class, 'id_articolo');
    }

    public function fornitore(): BelongsTo
    {
        return $this->belongsTo(Fornitore::class, 'id_fornitore');
    }
}
