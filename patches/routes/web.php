<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OperatoreController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UfficioController;
use Illuminate\Support\Facades\Route;

// Redirect root -> dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard: smista per ruolo
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ─── Profilo (Breeze) ────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─── Area Operatore ──────────────────────────────────────────────────────────
// Accessibile a operatore, ufficio e admin
Route::prefix('operatore')
    ->middleware(['auth', 'ruolo:operatore,ufficio,admin'])
    ->name('operatore.')
    ->group(function () {
        Route::get('/',          [OperatoreController::class, 'index'])->name('index');
        Route::get('/magazzino', [OperatoreController::class, 'magazzino'])->name('magazzino');
        Route::get('/movimenti', [OperatoreController::class, 'movimenti'])->name('movimenti');
        Route::get('/prestiti',  [OperatoreController::class, 'prestiti'])->name('prestiti');
    });

// ─── Area Ufficio ────────────────────────────────────────────────────────────
// Accessibile a ufficio e admin
Route::prefix('ufficio')
    ->middleware(['auth', 'ruolo:ufficio,admin'])
    ->name('ufficio.')
    ->group(function () {
        Route::get('/',          [UfficioController::class, 'index'])->name('index');
        Route::get('/articoli',  [UfficioController::class, 'articoli'])->name('articoli');
        Route::get('/ordini',    [UfficioController::class, 'ordini'])->name('ordini');
        Route::get('/report',    [UfficioController::class, 'report'])->name('report');
    });

// ─── Area Admin ──────────────────────────────────────────────────────────────
// Accessibile solo ad admin
Route::prefix('admin')
    ->middleware(['auth', 'ruolo:admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/',              [AdminController::class, 'index'])->name('index');
        Route::get('/utenti',        [AdminController::class, 'utenti'])->name('utenti');
        Route::get('/categorie',     [AdminController::class, 'categorie'])->name('categorie');
        Route::get('/impostazioni',  [AdminController::class, 'impostazioni'])->name('impostazioni');
    });

// Auth routes (Breeze)
require __DIR__.'/auth.php';
