<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movimento extends Model
{
    protected $table = 'movimenti';

    protected $fillable = [
        'id_articolo',
        'id_utente',
        'tipo',
        'quantita',
        'giacenza_dopo',
        'causale',
        'riferimento',
        'note',
    ];

    protected $casts = [
        'quantita'      => 'float',
        'giacenza_dopo' => 'float',
    ];

    public function articolo(): BelongsTo
    {
        return $this->belongsTo(Articolo::class, 'id_articolo');
    }

    public function utente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_utente');
    }
}
