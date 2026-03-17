<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRuolo
{
    public function handle(Request $request, Closure $next, string ...$ruoli): mixed
    {
        if (!auth()->check() || !in_array(auth()->user()->ruolo, $ruoli)) {
            abort(403, 'Accesso non autorizzato');
        }
        return $next($request);
    }
}
