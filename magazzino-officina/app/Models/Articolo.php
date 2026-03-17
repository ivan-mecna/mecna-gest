<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Articolo extends Model
{
    protected $table = 'articoli';

    protected $fillable = [
        'codice',
        'descrizione',
        'id_categoria',
        'posizione',
        'giacenza',
        'scorta_minima',
        'scorta_ottimale',
        'unita_misura',
        'fornitore',
        'codice_fornitore',
        'prezzo_unitario',
        'note',
        'attivo',
        'soglia_attiva',
    ];

    protected $casts = [
        'giacenza'        => 'float',
        'scorta_minima'   => 'float',
        'scorta_ottimale' => 'float',
        'prezzo_unitario' => 'float',
        'attivo'          => 'boolean',
        'soglia_attiva'   => 'boolean',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }

    public function movimenti(): HasMany
    {
        return $this->hasMany(Movimento::class, 'id_articolo');
    }

    public function ordineRighe(): HasMany
    {
        return $this->hasMany(OrdineRiga::class, 'id_articolo');
    }

    public function prestiti(): HasMany
    {
        return $this->hasMany(UtensiliPrestito::class, 'id_articolo');
    }

    public function prestitoAttivo()
    {
        return $this->prestiti()->whereNull('data_rientro')->latest()->first();
    }

    // Scopes
    public function scopeAttivi(Builder $query): Builder
    {
        return $query->where('attivo', true);
    }

    public function scopeSottoSoglia(Builder $query): Builder
    {
        return $query->where('attivo', true)
                     ->where('soglia_attiva', true)
                     ->whereColumn('giacenza', '<', 'scorta_minima');
    }

    public function scopeInWarning(Builder $query): Builder
    {
        return $query->where('attivo', true)
                     ->where('soglia_attiva', true)
                     ->whereColumn('giacenza', '>=', 'scorta_minima')
                     ->whereColumn('giacenza', '<', 'scorta_ottimale');
    }

    public function scopeUtensili(Builder $query): Builder
    {
        return $query->whereHas('categoria', fn($q) => $q->where('tipo', 'utensile'));
    }

    // Helpers
    public function getStatoGiacenzaAttribute(): string
    {
        if (!$this->soglia_attiva) return 'ok';
        if ($this->giacenza <= 0) return 'zero';
        if ($this->giacenza < $this->scorta_minima) return 'critico';
        if ($this->giacenza < $this->scorta_ottimale) return 'warning';
        return 'ok';
    }

    public function getDaOrdinareAttribute(): float
    {
        return max(0, $this->scorta_ottimale - $this->giacenza);
    }
}
