<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Preventivo extends Model
{
    protected $table = 'preventivi';

    protected $fillable = [
        'numero',
        'id_cliente',
        'id_utente',
        'stato',
        'data_emissione',
        'data_validita',
        'oggetto',
        'note_interne',
        'note_cliente',
        'sconto_globale',
        'totale_netto',
        'totale_ivato',
    ];

    protected $casts = [
        'data_emissione'  => 'date',
        'data_validita'   => 'date',
        'sconto_globale'  => 'float',
        'totale_netto'    => 'float',
        'totale_ivato'    => 'float',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    public function utente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_utente');
    }

    public function righe(): HasMany
    {
        return $this->hasMany(PreventivoRiga::class, 'id_preventivo')->orderBy('posizione');
    }

    public function getStatoBadgeClassAttribute(): string
    {
        return match($this->stato) {
            'bozza'     => 'badge-muted',
            'inviato'   => 'badge-blue',
            'accettato' => 'badge-green',
            'rifiutato' => 'badge-red',
            'scaduto'   => 'badge-orange',
            default     => 'badge-muted',
        };
    }
}
