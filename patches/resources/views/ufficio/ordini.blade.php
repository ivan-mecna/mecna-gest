@extends('layouts.ufficio')
@section('title', 'Ordini')

@section('content')
<div class="space-y-5">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Ordini</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestione ordini fornitori</p>
        </div>
        <button class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-lg flex items-center gap-1.5 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nuovo ordine
        </button>
    </div>

    {{-- Stato tabs --}}
    <div class="flex gap-2 border-b border-gray-200 pb-0">
        @foreach(['Tutti', 'Bozza', 'Inviato', 'Ricevuto parz.', 'Ricevuto', 'Annullato'] as $tab)
        <button class="px-3 py-2 text-sm font-medium {{ $loop->first ? 'text-indigo-700 border-b-2 border-indigo-600' : 'text-gray-500 hover:text-gray-700' }}">
            {{ $tab }}
        </button>
        @endforeach
    </div>

    {{-- Placeholder --}}
    <div class="bg-white border border-dashed border-gray-300 rounded-xl p-10 text-center shadow-sm">
        <p class="text-gray-500 font-medium">Tabella ordini in costruzione</p>
        <p class="text-gray-400 text-sm mt-1">Route: <code class="text-blue-600">{{ $routeName }}</code></p>
    </div>

</div>
@endsection
