<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ordine extends Model
{
    use HasFactory;

    protected $table = 'ordini';

    protected $fillable = [
        'numero',
        'fornitore',
        'stato',
        'data_prevista',
        'id_utente_creazione',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'data_prevista' => 'date',
        ];
    }

    // ─── Relazioni ───────────────────────────────────────────────────────────

    public function utenteCreazione(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_utente_creazione');
    }

    public function righe(): HasMany
    {
        return $this->hasMany(OrdineRiga::class, 'id_ordine');
    }

    public function movimenti(): HasMany
    {
        return $this->hasMany(Movimento::class, 'id_ordine');
    }
}
