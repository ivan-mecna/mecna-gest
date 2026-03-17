@extends('layouts.ufficio')
@section('title', 'Articoli')

@section('content')
<div class="space-y-5">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Articoli</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestione anagrafica articoli</p>
        </div>
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg flex items-center gap-1.5 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nuovo articolo
        </button>
    </div>

    {{-- Filtri --}}
    <div class="flex gap-3 flex-wrap">
        <input type="text" placeholder="Cerca codice o descrizione…"
               class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 w-64">
        <select class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option>Tutte le categorie</option>
        </select>
        <select class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option>Tutti gli stati</option>
            <option>OK</option>
            <option>Warning</option>
            <option>Critico</option>
        </select>
    </div>

    {{-- Placeholder tabella --}}
    <div class="bg-white border border-dashed border-gray-300 rounded-xl p-10 text-center shadow-sm">
        <p class="text-gray-500 font-medium">Tabella articoli in costruzione</p>
        <p class="text-gray-400 text-sm mt-1">Route: <code class="text-blue-600">{{ $routeName }}</code></p>
    </div>

</div>
@endsection
