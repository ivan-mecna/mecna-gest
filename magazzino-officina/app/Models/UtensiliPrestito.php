<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UtensiliPrestito extends Model
{
    protected $table = 'utensili_prestiti';

    protected $fillable = [
        'id_articolo',
        'id_utente',
        'data_uscita',
        'data_rientro_prevista',
        'data_rientro',
        'note',
    ];

    protected $casts = [
        'data_uscita'           => 'datetime',
        'data_rientro_prevista' => 'date',
        'data_rientro'          => 'datetime',
    ];

    public function articolo(): BelongsTo
    {
        return $this->belongsTo(Articolo::class, 'id_articolo');
    }

    public function utente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_utente');
    }

    public function isScaduto(): bool
    {
        if (!$this->data_rientro_prevista || $this->data_rientro) return false;
        return $this->data_rientro_prevista->isPast();
    }

    public function isAperto(): bool
    {
        return $this->data_rientro === null;
    }
}
