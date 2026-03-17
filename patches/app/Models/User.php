<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'ruolo',
        'attivo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'attivo'            => 'boolean',
        ];
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeAttivo($query)
    {
        return $query->where('attivo', true);
    }

    // ─── Relazioni ───────────────────────────────────────────────────────────

    public function movimenti(): HasMany
    {
        return $this->hasMany(Movimento::class, 'id_utente');
    }

    public function ordini(): HasMany
    {
        return $this->hasMany(Ordine::class, 'id_utente_creazione');
    }

    public function prestiti(): HasMany
    {
        return $this->hasMany(UtensilePrestito::class, 'id_utente_prelievo');
    }

    // ─── Helper ruolo ────────────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->ruolo === 'admin';
    }

    public function isUfficio(): bool
    {
        return $this->ruolo === 'ufficio';
    }

    public function isOperatore(): bool
    {
        return $this->ruolo === 'operatore';
    }
}
