<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategorieController extends Controller
{
    public function index()
    {
        $categorie = Categoria::withCount('articoli')->orderBy('nome')->get();
        return view('admin.categorie.index', compact('categorie'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome'   => 'required|string|max:100|unique:categorie,nome',
            'tipo'   => 'required|in:materiale,utensile,consumabile',
            'colore' => 'nullable|string|regex:/^#[0-9a-fA-F]{6}$/',
            'note'   => 'nullable|string',
        ]);

        Categoria::create([
            'nome'          => $request->nome,
            'slug'          => Str::slug($request->nome),
            'tipo'          => $request->tipo,
            'colore'        => $request->colore ?? '#6b7280',
            'soglia_attiva' => $request->boolean('soglia_attiva'),
            'note'          => $request->note,
        ]);

        return redirect()->route('admin.categorie.index')->with('success', 'Categoria creata');
    }

    public function update(Request $request, Categoria $categoria)
    {
        $request->validate([
            'nome'   => 'required|string|max:100|unique:categorie,nome,' . $categoria->id,
            'tipo'   => 'required|in:materiale,utensile,consumabile',
            'colore' => 'nullable|string|regex:/^#[0-9a-fA-F]{6}$/',
            'note'   => 'nullable|string',
        ]);

        $categoria->update([
            'nome'          => $request->nome,
            'slug'          => Str::slug($request->nome),
            'tipo'          => $request->tipo,
            'colore'        => $request->colore ?? $categoria->colore,
            'soglia_attiva' => $request->boolean('soglia_attiva'),
            'note'          => $request->note,
        ]);

        return redirect()->route('admin.categorie.index')->with('success', 'Categoria aggiornata');
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->articoli()->count() > 0) {
            return back()->with('error', 'Impossibile eliminare: ci sono articoli associati');
        }
        $categoria->delete();
        return redirect()->route('admin.categorie.index')->with('success', 'Categoria eliminata');
    }
}
