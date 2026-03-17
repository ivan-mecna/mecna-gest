<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdineRiga extends Model
{
    protected $table = 'ordine_righe';

    protected $fillable = [
        'id_ordine',
        'id_articolo',
        'quantita_ordinata',
        'quantita_ricevuta',
        'prezzo_unitario',
        'note',
    ];

    protected $casts = [
        'quantita_ordinata' => 'float',
        'quantita_ricevuta' => 'float',
        'prezzo_unitario'   => 'float',
    ];

    public function ordine(): BelongsTo
    {
        return $this->belongsTo(Ordine::class, 'id_ordine');
    }

    public function articolo(): BelongsTo
    {
        return $this->belongsTo(Articolo::class, 'id_articolo');
    }

    public function getPercentualeAttribute(): int
    {
        if ($this->quantita_ordinata <= 0) return 0;
        return (int) min(100, ($this->quantita_ricevuta / $this->quantita_ordinata) * 100);
    }

    public function getStatoRigaAttribute(): string
    {
        if ($this->quantita_ricevuta <= 0) return 'attesa';
        if ($this->quantita_ricevuta >= $this->quantita_ordinata) return 'completa';
        return 'parziale';
    }

    public function getQuantitaMancante(): float
    {
        return max(0, $this->quantita_ordinata - $this->quantita_ricevuta);
    }
}
