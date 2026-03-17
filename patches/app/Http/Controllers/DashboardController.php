<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Smista l'utente verso l'area appropriata in base al ruolo.
     */
    public function index(Request $request)
    {
        return match ($request->user()->ruolo) {
            'admin'   => redirect()->route('admin.index'),
            'ufficio' => redirect()->route('ufficio.index'),
            default   => redirect()->route('operatore.index'),
        };
    }
}
