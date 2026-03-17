<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', ['routeName' => 'admin.index']);
    }

    public function utenti()
    {
        return view('admin.utenti', ['routeName' => 'admin.utenti']);
    }

    public function categorie()
    {
        return view('admin.categorie', ['routeName' => 'admin.categorie']);
    }

    public function impostazioni()
    {
        return view('admin.impostazioni', ['routeName' => 'admin.impostazioni']);
    }
}
