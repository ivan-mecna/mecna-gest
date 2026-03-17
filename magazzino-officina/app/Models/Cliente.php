<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $table = 'clienti';

    protected $fillable = [
        'ragione_sociale',
        'partita_iva',
        'codice_fiscale',
        'indirizzo',
        'citta',
        'provincia',
        'cap',
        'referente',
        'email',
        'telefono',
        'note',
        'attivo',
    ];

    protected $casts = [
        'attivo' => 'boolean',
    ];

    public function preventivi(): HasMany
    {
        return $this->hasMany(Preventivo::class, 'id_cliente');
    }

    public function scopeAttivi(Builder $query): Builder
    {
        return $query->where('attivo', true);
    }
}
