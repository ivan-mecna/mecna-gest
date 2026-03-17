<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        return match(auth()->user()->ruolo) {
            'operatore' => redirect()->route('operatore.index'),
            'ufficio'   => redirect()->route('ufficio.giacenze'),
            'admin'     => redirect()->route('admin.dashboard'),
            default     => redirect()->route('login'),
        };
    }
}
