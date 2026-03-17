<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OperatoreController;
use App\Http\Controllers\UfficioController;
use App\Http\Controllers\OrdiniController;
use App\Http\Controllers\UtensiliController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticoliController;
use App\Http\Controllers\CategorieController;

// Root redirect
Route::get('/', fn() => redirect()->route('dashboard'));

// Auth routes (Breeze)
require __DIR__.'/auth.php';

// Dashboard (smista per ruolo)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// --- OPERATORE (accesso: operatore, ufficio, admin) ---
Route::middleware(['auth', 'ruolo:operatore,ufficio,admin'])->prefix('operatore')->name('operatore.')->group(function () {
    Route::get('/',                     [OperatoreController::class, 'index'])->name('index');
    Route::post('/cerca',               [OperatoreController::class, 'cerca'])->name('cerca');
    Route::post('/movimento',           [OperatoreController::class, 'movimento'])->name('movimento');
    Route::get('/prestiti',             [UtensiliController::class, 'index'])->name('prestiti');
    Route::post('/prestiti',            [UtensiliController::class, 'store'])->name('prestiti.store');
    Route::patch('/prestiti/{prestito}/rientro', [UtensiliController::class, 'rientro'])->name('prestiti.rientro');
});

// --- UFFICIO (accesso: ufficio, admin) ---
Route::middleware(['auth', 'ruolo:ufficio,admin'])->prefix('ufficio')->name('ufficio.')->group(function () {
    Route::get('/giacenze',             [UfficioController::class, 'giacenze'])->name('giacenze');
    Route::get('/storico/{articolo}',   [UfficioController::class, 'storico'])->name('storico');
    Route::get('/export-csv',           [UfficioController::class, 'exportCsv'])->name('export');
    Route::get('/report',               [UfficioController::class, 'report'])->name('report');
    Route::get('/ordini',               [OrdiniController::class, 'index'])->name('ordini.index');
    Route::get('/ordini/crea',          [OrdiniController::class, 'create'])->name('ordini.create');
    Route::post('/ordini',              [OrdiniController::class, 'store'])->name('ordini.store');
    Route::get('/ordini/{ordine}',      [OrdiniController::class, 'show'])->name('ordini.show');
    Route::patch('/ordini/{ordine}/stato', [OrdiniController::class, 'aggiornaStato'])->name('ordini.stato');
    Route::post('/ordini/{ordine}/ricevi', [OrdiniController::class, 'ricevi'])->name('ordini.ricevi');
});

// --- ADMIN (accesso: solo admin) ---
Route::middleware(['auth', 'ruolo:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',                     [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/utenti',               [AdminController::class, 'index'])->name('utenti.index');
    Route::post('/utenti',              [AdminController::class, 'store'])->name('utenti.store');
    Route::patch('/utenti/{user}',      [AdminController::class, 'update'])->name('utenti.update');
    Route::delete('/utenti/{user}',     [AdminController::class, 'destroy'])->name('utenti.destroy');
    Route::resource('articoli',         ArticoliController::class);
    Route::resource('categorie',        CategorieController::class)->except(['show', 'create', 'edit']);
});
