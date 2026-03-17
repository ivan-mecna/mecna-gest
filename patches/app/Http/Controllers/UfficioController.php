<?php

namespace App\Http\Controllers;

class UfficioController extends Controller
{
    public function index()
    {
        return view('ufficio.index', ['routeName' => 'ufficio.index']);
    }

    public function articoli()
    {
        return view('ufficio.articoli', ['routeName' => 'ufficio.articoli']);
    }

    public function ordini()
    {
        return view('ufficio.ordini', ['routeName' => 'ufficio.ordini']);
    }

    public function report()
    {
        return view('ufficio.report', ['routeName' => 'ufficio.report']);
    }
}
