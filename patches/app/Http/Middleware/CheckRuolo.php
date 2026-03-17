<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRuolo
{
    /**
     * Verifica che l'utente autenticato abbia uno dei ruoli richiesti.
     *
     * Uso nelle route:  ->middleware('ruolo:admin')
     *                   ->middleware('ruolo:ufficio,admin')
     */
    public function handle(Request $request, Closure $next, string ...$ruoli): Response
    {
        if (! $request->user() || ! in_array($request->user()->ruolo, $ruoli, true)) {
            abort(403, 'Accesso non autorizzato. Ruolo richiesto: ' . implode(' o ', $ruoli) . '.');
        }

        return $next($request);
    }
}
