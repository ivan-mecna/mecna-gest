<?php

namespace App\Http\Controllers;

use App\Models\Articolo;
use App\Models\Movimento;
use Illuminate\Http\Request;

class OperatoreController extends Controller
{
    public function index()
    {
        return view('operatore.index');
    }

    public function cerca(Request $request)
    {
        $query = $request->input('q', '');

        if (empty($query)) {
            return response()->json(['articolo' => null]);
        }

        $articolo = Articolo::with('categoria')
            ->attivi()
            ->where(function ($q) use ($query) {
                $q->where('codice', $query)
                  ->orWhere('codice', 'LIKE', "%{$query}%")
                  ->orWhere('descrizione', 'LIKE', "%{$query}%");
            })
            ->first();

        if (!$articolo) {
            return response()->json(['articolo' => null, 'message' => 'Articolo non trovato']);
        }

        return response()->json([
            'articolo' => [
                'id'              => $articolo->id,
                'codice'          => $articolo->codice,
                'descrizione'     => $articolo->descrizione,
                'giacenza'        => $articolo->giacenza,
                'unita_misura'    => $articolo->unita_misura,
                'scorta_minima'   => $articolo->scorta_minima,
                'scorta_ottimale' => $articolo->scorta_ottimale,
                'posizione'       => $articolo->posizione,
                'stato'           => $articolo->stato_giacenza,
                'categoria'       => $articolo->categoria?->nome,
            ]
        ]);
    }

    public function movimento(Request $request)
    {
        $request->validate([
            'id_articolo' => 'required|exists:articoli,id',
            'tipo'        => 'required|in:carico,scarico',
            'quantita'    => 'required|numeric|min:0.001',
            'causale'     => 'nullable|string|max:255',
            'note'        => 'nullable|string|max:500',
        ]);

        $articolo = Articolo::findOrFail($request->id_articolo);

        if ($request->tipo === 'scarico' && $articolo->giacenza < $request->quantita) {
            return response()->json([
                'success' => false,
                'message' => "Giacenza insufficiente. Disponibile: {$articolo->giacenza} {$articolo->unita_misura}"
            ], 422);
        }

        $nuovaGiacenza = $request->tipo === 'carico'
            ? $articolo->giacenza + $request->quantita
            : $articolo->giacenza - $request->quantita;

        Movimento::create([
            'id_articolo'   => $articolo->id,
            'id_utente'     => auth()->id(),
            'tipo'          => $request->tipo,
            'quantita'      => $request->quantita,
            'giacenza_dopo' => $nuovaGiacenza,
            'causale'       => $request->causale,
            'note'          => $request->note,
        ]);

        $articolo->update(['giacenza' => $nuovaGiacenza]);

        return response()->json([
            'success'          => true,
            'nuova_giacenza'   => $nuovaGiacenza,
            'stato'            => $articolo->fresh()->stato_giacenza,
            'message'          => ucfirst($request->tipo) . " di {$request->quantita} {$articolo->unita_misura} registrato",
        ]);
    }
}
