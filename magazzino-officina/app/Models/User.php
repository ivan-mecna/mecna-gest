<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'ruolo',
        'attivo',
        'ultimo_accesso',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'ultimo_accesso'    => 'datetime',
            'password'          => 'hashed',
            'attivo'            => 'boolean',
        ];
    }

    public function movimenti(): HasMany
    {
        return $this->hasMany(Movimento::class, 'id_utente');
    }

    public function prestiti(): HasMany
    {
        return $this->hasMany(UtensiliPrestito::class, 'id_utente');
    }

    public function ordini(): HasMany
    {
        return $this->hasMany(Ordine::class, 'id_utente');
    }

    public function isAdmin(): bool
    {
        return $this->ruolo === 'admin';
    }

    public function isUfficio(): bool
    {
        return in_array($this->ruolo, ['ufficio', 'admin']);
    }
}
