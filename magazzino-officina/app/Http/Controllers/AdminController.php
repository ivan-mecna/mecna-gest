<?php

namespace App\Http\Controllers;

use App\Models\Articolo;
use App\Models\Movimento;
use App\Models\Ordine;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $utentiAttivi    = User::where('attivo', true)->count();
        $totaleArticoli  = Articolo::attivi()->count();
        $sottoSoglia     = Articolo::sottoSoglia()->count();
        $movimentiOggi   = Movimento::whereDate('created_at', today())->count();
        $ordiniAperti    = Ordine::whereIn('stato', ['bozza', 'inviato', 'ricevuto_parziale'])->count();

        return view('admin.dashboard', compact(
            'utentiAttivi', 'totaleArticoli', 'sottoSoglia', 'movimentiOggi', 'ordiniAperti'
        ));
    }

    public function index()
    {
        $utenti = User::orderBy('name')->get();
        return view('admin.utenti.index', compact('utenti'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'ruolo'    => 'required|in:operatore,ufficio,admin',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'ruolo'    => $request->ruolo,
            'attivo'   => true,
        ]);

        return redirect()->route('admin.utenti.index')->with('success', 'Utente creato con successo');
    }

    public function update(Request $request, User $user)
    {
        // Non permette di modificare se stessi il proprio ruolo
        if ($user->id === auth()->id() && $request->has('ruolo') && $request->ruolo !== $user->ruolo) {
            return back()->with('error', 'Non puoi modificare il tuo stesso ruolo');
        }

        $request->validate([
            'ruolo'  => 'sometimes|in:operatore,ufficio,admin',
            'attivo' => 'sometimes|boolean',
        ]);

        $data = [];
        if ($request->has('ruolo'))  $data['ruolo']  = $request->ruolo;
        if ($request->has('attivo')) $data['attivo'] = (bool) $request->attivo;

        $user->update($data);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Utente aggiornato');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Non puoi disattivare te stesso'], 422);
            }
            return back()->with('error', 'Non puoi disattivare il tuo stesso account');
        }

        $user->update(['attivo' => false]);

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Utente disattivato');
    }

    // CRUD Articoli e Categorie sono gestiti separatamente
}
