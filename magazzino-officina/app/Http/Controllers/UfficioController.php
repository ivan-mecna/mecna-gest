<?php

namespace App\Http\Controllers;

use App\Models\Articolo;
use App\Models\Categoria;
use App\Models\Movimento;
use App\Models\Ordine;
use Illuminate\Http\Request;

class UfficioController extends Controller
{
    public function giacenze(Request $request)
    {
        $query = Articolo::with('categoria')->attivi();

        if ($request->filled('cerca')) {
            $s = $request->cerca;
            $query->where(fn($q) => $q->where('codice', 'LIKE', "%$s%")
                                      ->orWhere('descrizione', 'LIKE', "%$s%"));
        }

        if ($request->filled('categoria')) {
            $query->where('id_categoria', $request->categoria);
        }

        if ($request->filled('stato')) {
            $query->when($request->stato === 'critico',  fn($q) => $q->whereColumn('giacenza', '<', 'scorta_minima')->where('giacenza', '>', 0))
                  ->when($request->stato === 'warning',  fn($q) => $q->whereColumn('giacenza', '>=', 'scorta_minima')->whereColumn('giacenza', '<', 'scorta_ottimale'))
                  ->when($request->stato === 'ok',       fn($q) => $q->whereColumn('giacenza', '>=', 'scorta_ottimale'))
                  ->when($request->stato === 'zero',     fn($q) => $q->where('giacenza', '<=', 0));
        }

        $articoli   = $query->orderBy('descrizione')->paginate(50)->withQueryString();
        $categorie  = Categoria::orderBy('nome')->get();

        return view('ufficio.giacenze', compact('articoli', 'categorie'));
    }

    public function storico(Articolo $articolo)
    {
        $movimenti = $articolo->movimenti()
            ->with('utente')
            ->latest()
            ->paginate(30);

        return view('ufficio.storico', compact('articolo', 'movimenti'));
    }

    public function exportCsv(Request $request)
    {
        $query = Articolo::with('categoria')->attivi();

        if ($request->filled('cerca')) {
            $s = $request->cerca;
            $query->where(fn($q) => $q->where('codice', 'LIKE', "%$s%")
                                      ->orWhere('descrizione', 'LIKE', "%$s%"));
        }
        if ($request->filled('categoria')) {
            $query->where('id_categoria', $request->categoria);
        }
        if ($request->filled('stato')) {
            $query->when($request->stato === 'critico', fn($q) => $q->whereColumn('giacenza', '<', 'scorta_minima'))
                  ->when($request->stato === 'warning', fn($q) => $q->whereColumn('giacenza', '>=', 'scorta_minima')->whereColumn('giacenza', '<', 'scorta_ottimale'))
                  ->when($request->stato === 'ok',      fn($q) => $q->whereColumn('giacenza', '>=', 'scorta_ottimale'))
                  ->when($request->stato === 'zero',    fn($q) => $q->where('giacenza', '<=', 0));
        }

        $articoli = $query->orderBy('descrizione')->get();

        $filename = 'giacenze_' . now()->format('Ymd') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($articoli) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM per Excel
            fputs($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Codice', 'Descrizione', 'Categoria', 'Posizione', 'Giacenza', 'Minima', 'Ottimale', 'UM', 'Stato', 'Fornitore', 'Codice Fornitore'], ';');

            foreach ($articoli as $a) {
                fputcsv($out, [
                    $a->codice,
                    $a->descrizione,
                    $a->categoria?->nome ?? '',
                    $a->posizione ?? '',
                    number_format($a->giacenza, 3, ',', ''),
                    number_format($a->scorta_minima, 3, ',', ''),
                    number_format($a->scorta_ottimale, 3, ',', ''),
                    $a->unita_misura,
                    strtoupper($a->stato_giacenza),
                    $a->fornitore ?? '',
                    $a->codice_fornitore ?? '',
                ], ';');
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function report(Request $request)
    {
        $giorni = (int) $request->get('giorni', 30);
        $giorni = in_array($giorni, [7, 30, 90]) ? $giorni : 30;
        $da     = now()->subDays($giorni)->startOfDay();

        // Movimenti per giorno (ultimi N giorni)
        $movimentiPerGiorno = Movimento::selectRaw("DATE(created_at) as giorno, tipo, SUM(quantita) as totale, COUNT(*) as numero")
            ->where('created_at', '>=', $da)
            ->groupByRaw("DATE(created_at), tipo")
            ->orderBy('giorno')
            ->get()
            ->groupBy('giorno');

        // Prepara array per il grafico
        $labels   = [];
        $carichi  = [];
        $scarichi = [];
        for ($i = $giorni - 1; $i >= 0; $i--) {
            $giorno = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('d/m');
            $dati = $movimentiPerGiorno->get($giorno, collect());
            $carichi[]  = (float) ($dati->where('tipo', 'carico')->first()?->totale ?? 0);
            $scarichi[] = (float) ($dati->where('tipo', 'scarico')->first()?->totale ?? 0);
        }

        // Top 10 articoli più movimentati
        $topArticoli = Movimento::selectRaw('id_articolo, COUNT(*) as num_movimenti, SUM(CASE WHEN tipo=\'scarico\' THEN quantita ELSE 0 END) as totale_scaricato')
            ->with('articolo')
            ->where('created_at', '>=', $da)
            ->groupBy('id_articolo')
            ->orderByDesc('num_movimenti')
            ->limit(10)
            ->get();

        // Consumi per categoria
        $consumiCategoria = Movimento::selectRaw('c.nome as categoria, SUM(m.quantita) as totale')
            ->from('movimenti as m')
            ->join('articoli as a', 'a.id', '=', 'm.id_articolo')
            ->join('categorie as c', 'c.id', '=', 'a.id_categoria')
            ->where('m.tipo', 'scarico')
            ->where('m.created_at', '>=', $da)
            ->groupBy('c.nome')
            ->orderByDesc('totale')
            ->get();

        $maxConsumo = $consumiCategoria->max('totale') ?: 1;

        // Riepilogo giacenze
        $totaleArticoli = Articolo::attivi()->count();
        $articoliOk       = Articolo::attivi()->whereColumn('giacenza', '>=', 'scorta_ottimale')->count();
        $articoliWarning  = Articolo::attivi()->whereColumn('giacenza', '>=', 'scorta_minima')->whereColumn('giacenza', '<', 'scorta_ottimale')->count();
        $articoliCritici  = Articolo::attivi()->whereColumn('giacenza', '<', 'scorta_minima')->where('giacenza', '>', 0)->count();
        $articoliZero     = Articolo::attivi()->where('giacenza', '<=', 0)->count();

        // Ordini aperti
        $ordiniAperti = Ordine::whereIn('stato', ['bozza', 'inviato', 'ricevuto_parziale'])->count();

        // Movimenti nel periodo
        $totaleMovimenti = Movimento::where('created_at', '>=', $da)->count();

        return view('ufficio.report', compact(
            'giorni', 'labels', 'carichi', 'scarichi',
            'topArticoli', 'consumiCategoria', 'maxConsumo',
            'totaleArticoli', 'articoliOk', 'articoliWarning', 'articoliCritici', 'articoliZero',
            'ordiniAperti', 'totaleMovimenti'
        ));
    }
}
