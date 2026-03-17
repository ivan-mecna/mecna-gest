<?php

namespace App\Providers;

use Illuminate\Auth\Events\Login;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Usa il template di paginazione semplice per compatibilità con le classi MECNA
        Paginator::defaultView('pagination::default');

        // Aggiorna ultimo accesso al login
        Event::listen(Login::class, function (Login $event) {
            $event->user->update(['ultimo_accesso' => now()]);
        });
    }
}
