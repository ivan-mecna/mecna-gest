<?php

namespace App\Http\Controllers;

use App\Models\Articolo;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticoliController extends Controller
{
    public function index(Request $request)
    {
        $query = Articolo::with('categoria');
        if ($request->filled('cerca')) {
            $s = $request->cerca;
            $query->where(fn($q) => $q->where('codice', 'LIKE', "%$s%")->orWhere('descrizione', 'LIKE', "%$s%"));
        }
        $articoli  = $query->orderBy('codice')->paginate(50)->withQueryString();
        $categorie = Categoria::orderBy('nome')->get();
        return view('admin.articoli.index', compact('articoli', 'categorie'));
    }

    public function create()
    {
        $categorie = Categoria::orderBy('nome')->get();
        return view('admin.articoli.create', compact('categorie'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codice'          => 'required|string|unique:articoli,codice|max:50',
            'descrizione'     => 'required|string|max:255',
            'id_categoria'    => 'required|exists:categorie,id',
            'posizione'       => 'nullable|string|max:50',
            'scorta_minima'   => 'nullable|numeric|min:0',
            'scorta_ottimale' => 'nullable|numeric|min:0',
            'unita_misura'    => 'nullable|string|max:20',
            'fornitore'       => 'nullable|string|max:255',
            'codice_fornitore'=> 'nullable|string|max:100',
            'prezzo_unitario' => 'nullable|numeric|min:0',
            'note'            => 'nullable|string',
        ]);

        $categoria = Categoria::find($request->id_categoria);
        $sogliaDefault = $categoria ? $categoria->soglia_attiva : true;

        Articolo::create($request->only([
            'codice', 'descrizione', 'id_categoria', 'posizione',
            'scorta_minima', 'scorta_ottimale', 'unita_misura',
            'fornitore', 'codice_fornitore', 'prezzo_unitario', 'note',
        ]) + [
            'giacenza'      => 0,
            'attivo'        => true,
            'soglia_attiva' => $request->has('soglia_attiva')
                                ? $request->boolean('soglia_attiva')
                                : $sogliaDefault,
        ]);

        return redirect()->route('admin.articoli.index')->with('success', 'Articolo creato');
    }

    public function show(Articolo $articolo)
    {
        return redirect()->route('admin.articoli.edit', $articolo);
    }

    public function edit(Articolo $articolo)
    {
        $categorie = Categoria::orderBy('nome')->get();
        return view('admin.articoli.edit', compact('articolo', 'categorie'));
    }

    public function update(Request $request, Articolo $articolo)
    {
        $request->validate([
            'codice'          => 'required|string|max:50|unique:articoli,codice,' . $articolo->id,
            'descrizione'     => 'required|string|max:255',
            'id_categoria'    => 'required|exists:categorie,id',
            'posizione'       => 'nullable|string|max:50',
            'scorta_minima'   => 'nullable|numeric|min:0',
            'scorta_ottimale' => 'nullable|numeric|min:0',
            'unita_misura'    => 'nullable|string|max:20',
            'fornitore'       => 'nullable|string|max:255',
            'codice_fornitore'=> 'nullable|string|max:100',
            'prezzo_unitario' => 'nullable|numeric|min:0',
            'note'            => 'nullable|string',
            'attivo'          => 'boolean',
            'soglia_attiva'   => 'boolean',
        ]);

        $articolo->update($request->only([
            'codice', 'descrizione', 'id_categoria', 'posizione',
            'scorta_minima', 'scorta_ottimale', 'unita_misura',
            'fornitore', 'codice_fornitore', 'prezzo_unitario', 'note', 'attivo',
        ]) + ['soglia_attiva' => $request->boolean('soglia_attiva')]);

        return redirect()->route('admin.articoli.index')->with('success', 'Articolo aggiornato');
    }

    public function destroy(Articolo $articolo)
    {
        $articolo->update(['attivo' => false]);
        return redirect()->route('admin.articoli.index')->with('success', 'Articolo disattivato');
    }
}
