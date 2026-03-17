<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ordine extends Model
{
    protected $table = 'ordini';

    protected $fillable = [
        'numero',
        'fornitore',
        'stato',
        'data_prevista',
        'note',
        'id_utente',
    ];

    protected $casts = [
        'data_prevista' => 'date',
    ];

    public function righe(): HasMany
    {
        return $this->hasMany(OrdineRiga::class, 'id_ordine');
    }

    public function utente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_utente');
    }

    public function isCompletato(): bool
    {
        return $this->righe->every(fn($r) => $r->quantita_ricevuta >= $r->quantita_ordinata);
    }

    public function getStatoBadgeClassAttribute(): string
    {
        return match($this->stato) {
            'bozza'            => 'badge-muted',
            'inviato'          => 'badge-blue',
            'ricevuto_parziale'=> 'badge-orange',
            'ricevuto'         => 'badge-green',
            'annullato'        => 'badge-red',
            default            => 'badge-muted',
        };
    }
}
