<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Articolo extends Model
{
    use HasFactory;

    protected $table = 'articoli';

    protected $fillable = [
        'codice',
        'descrizione',
        'id_categoria',
        'unita_misura',
        'giacenza_attuale',
        'giacenza_minima',
        'giacenza_ottimale',
        'posizione',
        'fornitore',
        'codice_fornitore',
        'note',
        'attivo',
    ];

    protected function casts(): array
    {
        return [
            'giacenza_attuale'  => 'decimal:3',
            'giacenza_minima'   => 'decimal:3',
            'giacenza_ottimale' => 'decimal:3',
            'attivo'            => 'boolean',
        ];
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeAttivo($query)
    {
        return $query->where('attivo', true);
    }

    /**
     * Articoli la cui giacenza attuale è <= giacenza minima.
     */
    public function scopeSottoSoglia($query)
    {
        return $query->whereColumn('giacenza_attuale', '<=', 'giacenza_minima');
    }

    // ─── Attributi calcolati ──────────────────────────────────────────────────

    /**
     * Restituisce 'critico', 'warning' o 'ok' in base alle giacenze.
     */
    public function getStatoGiacenzaAttribute(): string
    {
        $attuale   = (float) $this->giacenza_attuale;
        $minima    = (float) $this->giacenza_minima;
        $ottimale  = (float) $this->giacenza_ottimale;

        if ($attuale <= $minima) {
            return 'critico';
        }

        if ($attuale < $ottimale) {
            return 'warning';
        }

        return 'ok';
    }

    // ─── Relazioni ───────────────────────────────────────────────────────────

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }

    public function movimenti(): HasMany
    {
        return $this->hasMany(Movimento::class, 'id_articolo');
    }

    public function prestiti(): HasMany
    {
        return $this->hasMany(UtensilePrestito::class, 'id_articolo');
    }

    public function ordineRighe(): HasMany
    {
        return $this->hasMany(OrdineRiga::class, 'id_articolo');
    }
}
