@extends('layouts.officina')
@section('title', 'Magazzino')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">Magazzino</h1>
        <span class="bg-blue-600 text-white text-sm font-semibold px-3 py-1 rounded-full">Giacenze</span>
    </div>

    {{-- Barra ricerca placeholder --}}
    <div class="flex gap-3">
        <div class="flex-1 bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 flex items-center gap-3">
            <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
            </svg>
            <span class="text-gray-500">Cerca articolo o scansiona barcode…</span>
        </div>
    </div>

    {{-- Placeholder contenuto --}}
    <div class="bg-gray-800 border border-dashed border-gray-600 rounded-xl p-8 text-center">
        <svg class="w-12 h-12 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
        <p class="text-gray-400 text-lg font-medium">Lista articoli in costruzione</p>
        <p class="text-gray-600 text-sm mt-1">Route: <code class="text-blue-400">{{ $routeName }}</code></p>
    </div>

</div>
@endsection
