<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movimento extends Model
{
    use HasFactory;

    protected $table = 'movimenti';

    protected $fillable = [
        'id_articolo',
        'id_utente',
        'tipo',
        'quantita',
        'giacenza_post',
        'causale',
        'id_ordine',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'quantita'      => 'decimal:3',
            'giacenza_post' => 'decimal:3',
        ];
    }

    // ─── Evento creating ─────────────────────────────────────────────────────

    /**
     * Prima del salvataggio:
     * - calcola giacenza_post
     * - aggiorna giacenza_attuale sull'articolo
     */
    protected static function booted(): void
    {
        static::creating(function (Movimento $movimento) {
            $articolo = Articolo::lockForUpdate()->find($movimento->id_articolo);

            if (! $articolo) {
                return;
            }

            $attuale   = (float) $articolo->giacenza_attuale;
            $quantita  = (float) $movimento->quantita;

            $nuova = $movimento->tipo === 'carico'
                ? $attuale + $quantita
                : $attuale - $quantita;

            $movimento->giacenza_post = $nuova;

            $articolo->update(['giacenza_attuale' => $nuova]);
        });
    }

    // ─── Relazioni ───────────────────────────────────────────────────────────

    public function articolo(): BelongsTo
    {
        return $this->belongsTo(Articolo::class, 'id_articolo');
    }

    public function utente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_utente');
    }

    public function ordine(): BelongsTo
    {
        return $this->belongsTo(Ordine::class, 'id_ordine');
    }
}
