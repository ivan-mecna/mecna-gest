<?php

namespace App\Http\Controllers;

use App\Models\Articolo;
use App\Models\UtensiliPrestito;
use Illuminate\Http\Request;

class UtensiliController extends Controller
{
    public function index()
    {
        $fuori = UtensiliPrestito::with('articolo.categoria', 'utente')
            ->whereNull('data_rientro')
            ->latest('data_uscita')
            ->get();

        $utensiliDisponibili = Articolo::with('categoria')
            ->utensili()
            ->attivi()
            ->whereDoesntHave('prestiti', fn($q) => $q->whereNull('data_rientro'))
            ->orderBy('descrizione')
            ->get();

        return view('operatore.prestiti', compact('fuori', 'utensiliDisponibili'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_articolo'          => 'required|exists:articoli,id',
            'data_rientro_prevista'=> 'nullable|date|after_or_equal:today',
            'note'                 => 'nullable|string|max:500',
        ]);

        $articolo = Articolo::with('categoria')->findOrFail($request->id_articolo);

        // Verifica che sia un utensile
        if ($articolo->categoria?->tipo !== 'utensile') {
            return response()->json(['success' => false, 'message' => 'Articolo non è un utensile'], 422);
        }

        // Verifica che non sia già fuori
        $prestitoAperto = UtensiliPrestito::where('id_articolo', $articolo->id)
            ->whereNull('data_rientro')
            ->first();

        if ($prestitoAperto) {
            return response()->json([
                'success' => false,
                'message' => "Utensile già fuori officina (preso da {$prestitoAperto->utente->name})"
            ], 422);
        }

        $prestito = UtensiliPrestito::create([
            'id_articolo'          => $articolo->id,
            'id_utente'            => auth()->id(),
            'data_rientro_prevista'=> $request->data_rientro_prevista,
            'note'                 => $request->note,
        ]);

        $prestito->load('articolo', 'utente');

        return response()->json([
            'success'  => true,
            'message'  => "Utensile {$articolo->descrizione} registrato come prelevato",
            'prestito' => [
                'id'          => $prestito->id,
                'articolo'    => $articolo->descrizione,
                'utente'      => auth()->user()->name,
                'data_uscita' => $prestito->data_uscita->format('d/m/Y H:i'),
            ]
        ]);
    }

    public function rientro(UtensiliPrestito $prestito)
    {
        if ($prestito->data_rientro) {
            return response()->json(['success' => false, 'message' => 'Rientro già registrato'], 422);
        }

        $prestito->update(['data_rientro' => now()]);

        return response()->json([
            'success' => true,
            'message' => "Rientro di {$prestito->articolo->descrizione} registrato",
        ]);
    }
}
