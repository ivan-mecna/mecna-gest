<?php

namespace App\Http\Controllers;

use App\Models\Articolo;
use App\Models\Movimento;
use App\Models\Ordine;
use App\Models\OrdineRiga;
use Illuminate\Http\Request;

class OrdiniController extends Controller
{
    public function index(Request $request)
    {
        $query = Ordine::with('righe.articolo')->latest();

        if ($request->filled('stato')) {
            $query->where('stato', $request->stato);
        }
        if ($request->filled('fornitore')) {
            $query->where('fornitore', 'LIKE', '%' . $request->fornitore . '%');
        }

        $ordini = $query->paginate(20)->withQueryString();
        return view('ufficio.ordini.index', compact('ordini'));
    }

    public function create()
    {
        $sottoSoglia = Articolo::with('categoria')->sottoSoglia()->orderBy('descrizione')->get();
        $articoli    = Articolo::with('categoria')->attivi()->orderBy('descrizione')->get();
        return view('ufficio.ordini.crea', compact('sottoSoglia', 'articoli'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fornitore'       => 'required|string|max:255',
            'data_prevista'   => 'nullable|date',
            'note'            => 'nullable|string',
            'righe'           => 'required|array|min:1',
            'righe.*.id_articolo'       => 'required|exists:articoli,id',
            'righe.*.quantita_ordinata' => 'required|numeric|min:0.001',
        ]);

        // Genera numero ordine: ORD-YYYY-NNN
        $anno    = now()->year;
        $ultimo  = Ordine::whereYear('created_at', $anno)->count();
        $numero  = sprintf('ORD-%d-%03d', $anno, $ultimo + 1);

        $ordine = Ordine::create([
            'numero'       => $numero,
            'fornitore'    => $request->fornitore,
            'stato'        => $request->input('azione') === 'invia' ? 'inviato' : 'bozza',
            'data_prevista'=> $request->data_prevista,
            'note'         => $request->note,
            'id_utente'    => auth()->id(),
        ]);

        foreach ($request->righe as $riga) {
            OrdineRiga::create([
                'id_ordine'         => $ordine->id,
                'id_articolo'       => $riga['id_articolo'],
                'quantita_ordinata' => $riga['quantita_ordinata'],
                'quantita_ricevuta' => 0,
            ]);
        }

        return redirect()->route('ufficio.ordini.show', $ordine)
                         ->with('success', "Ordine {$numero} creato con successo");
    }

    public function show(Ordine $ordine)
    {
        $ordine->load('righe.articolo', 'utente');

        // Movimenti collegati all'ordine
        $movimentiOrdine = Movimento::with('articolo', 'utente')
            ->where('riferimento', $ordine->numero)
            ->latest()
            ->get();

        return view('ufficio.ordini.show', compact('ordine', 'movimentiOrdine'));
    }

    public function aggiornaStato(Request $request, Ordine $ordine)
    {
        $request->validate(['stato' => 'required|in:bozza,inviato,annullato']);

        $nuovoStato = $request->stato;

        // Solo admin può annullare ordini già inviati
        if ($nuovoStato === 'annullato' && $ordine->stato === 'inviato' && !auth()->user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Solo admin può annullare ordini inviati'], 403);
        }

        // Transizioni valide
        $transizioniValide = [
            'bozza'    => ['inviato', 'annullato'],
            'inviato'  => ['annullato'],
        ];

        if (!in_array($nuovoStato, $transizioniValide[$ordine->stato] ?? [])) {
            return response()->json(['success' => false, 'message' => 'Transizione di stato non valida'], 422);
        }

        $ordine->update(['stato' => $nuovoStato]);

        return response()->json(['success' => true, 'stato' => $nuovoStato]);
    }

    public function ricevi(Request $request, Ordine $ordine)
    {
        $request->validate([
            'righe'                        => 'required|array',
            'righe.*.id'                   => 'required|exists:ordine_righe,id',
            'righe.*.quantita_ricevuta'    => 'required|numeric|min:0',
        ]);

        if (!in_array($ordine->stato, ['inviato', 'ricevuto_parziale'])) {
            return response()->json(['success' => false, 'message' => 'Ordine non in stato ricevibile'], 422);
        }

        $movimentiCreati = [];

        foreach ($request->righe as $datiRiga) {
            $riga = OrdineRiga::findOrFail($datiRiga['id']);
            if ($riga->id_ordine !== $ordine->id) continue;

            $qtaRicevuta = (float) $datiRiga['quantita_ricevuta'];
            if ($qtaRicevuta <= 0) continue;

            $nuovaRicevuta = $riga->quantita_ricevuta + $qtaRicevuta;
            $riga->update(['quantita_ricevuta' => $nuovaRicevuta]);

            // Aggiorna giacenza articolo
            $articolo = $riga->articolo;
            $nuovaGiacenza = $articolo->giacenza + $qtaRicevuta;

            Movimento::create([
                'id_articolo'   => $articolo->id,
                'id_utente'     => auth()->id(),
                'tipo'          => 'carico',
                'quantita'      => $qtaRicevuta,
                'giacenza_dopo' => $nuovaGiacenza,
                'causale'       => "Ricezione ordine #{$ordine->numero}",
                'riferimento'   => $ordine->numero,
            ]);

            $articolo->update(['giacenza' => $nuovaGiacenza]);
            $movimentiCreati[] = $articolo->codice . ': +' . $qtaRicevuta;
        }

        // Determina nuovo stato ordine
        $ordine->load('righe');
        $tutteComplete = $ordine->righe->every(fn($r) => $r->quantita_ricevuta >= $r->quantita_ordinata);
        $almenoUna     = $ordine->righe->some(fn($r) => $r->quantita_ricevuta > 0);

        $nuovoStato = $tutteComplete ? 'ricevuto' : ($almenoUna ? 'ricevuto_parziale' : $ordine->stato);
        $ordine->update(['stato' => $nuovoStato]);

        return response()->json([
            'success'    => true,
            'stato'      => $nuovoStato,
            'movimenti'  => $movimentiCreati,
            'message'    => count($movimentiCreati) . ' movimenti di carico registrati',
        ]);
    }
}
