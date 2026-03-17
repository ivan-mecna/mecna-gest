<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PreventivoRiga extends Model
{
    protected $table = 'preventivo_righe';

    protected $fillable = [
        'id_preventivo',
        'id_articolo',
        'posizione',
        'descrizione_override',
        'quantita',
        'prezzo_acquisto',
        'ricarico',
        'prezzo_vendita',
        'sconto',
        'prezzo_finale',
        'note',
    ];

    protected $casts = [
        'quantita'        => 'float',
        'prezzo_acquisto' => 'float',
        'ricarico'        => 'float',
        'prezzo_vendita'  => 'float',
        'sconto'          => 'float',
        'prezzo_finale'   => 'float',
    ];

    public function preventivo(): BelongsTo
    {
        return $this->belongsTo(Preventivo::class, 'id_preventivo');
    }

    public function articolo(): BelongsTo
    {
        return $this->belongsTo(Articolo::class, 'id_articolo');
    }

    public function getDescrizioneAttribute(): string
    {
        return $this->descrizione_override ?? $this->articolo?->descrizione ?? '';
    }

    public function getTotaleRigaAttribute(): float
    {
        return round($this->prezzo_finale * $this->quantita, 4);
    }
}
