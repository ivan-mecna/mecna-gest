<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrdineRiga extends Model
{
    use HasFactory;

    protected $table = 'ordini_righe';

    protected $fillable = [
        'id_ordine',
        'id_articolo',
        'quantita_ordinata',
        'quantita_ricevuta',
        'prezzo_unitario',
    ];

    protected function casts(): array
    {
        return [
            'quantita_ordinata'  => 'decimal:3',
            'quantita_ricevuta'  => 'decimal:3',
            'prezzo_unitario'    => 'decimal:2',
        ];
    }

    // ─── Relazioni ───────────────────────────────────────────────────────────

    public function ordine(): BelongsTo
    {
        return $this->belongsTo(Ordine::class, 'id_ordine');
    }

    public function articolo(): BelongsTo
    {
        return $this->belongsTo(Articolo::class, 'id_articolo');
    }
}
