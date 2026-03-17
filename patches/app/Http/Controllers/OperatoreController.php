<?php

namespace App\Http\Controllers;

class OperatoreController extends Controller
{
    public function index()
    {
        return view('operatore.index', ['routeName' => 'operatore.index']);
    }

    public function magazzino()
    {
        return view('operatore.magazzino', ['routeName' => 'operatore.magazzino']);
    }

    public function movimenti()
    {
        return view('operatore.movimenti', ['routeName' => 'operatore.movimenti']);
    }

    public function prestiti()
    {
        return view('operatore.prestiti', ['routeName' => 'operatore.prestiti']);
    }
}
