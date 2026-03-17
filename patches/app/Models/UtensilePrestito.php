<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UtensilePrestito extends Model
{
    use HasFactory;

    protected $table = 'utensili_prestiti';

    protected $fillable = [
        'id_articolo',
        'id_utente_prelievo',
        'data_uscita',
        'data_rientro_prevista',
        'data_rientro',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'data_uscita'            => 'datetime',
            'data_rientro_prevista'  => 'date',
            'data_rientro'           => 'datetime',
        ];
    }

    // ─── Relazioni ───────────────────────────────────────────────────────────

    public function articolo(): BelongsTo
    {
        return $this->belongsTo(Articolo::class, 'id_articolo');
    }

    public function utentePrelievo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_utente_prelievo');
    }
}
