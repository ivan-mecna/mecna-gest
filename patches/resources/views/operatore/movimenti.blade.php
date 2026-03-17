@extends('layouts.officina')
@section('title', 'Movimenti')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">Movimenti</h1>
        <button class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-xl flex items-center gap-2 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nuovo movimento
        </button>
    </div>

    {{-- Filtri tipo --}}
    <div class="flex gap-2">
        <button class="px-4 py-2 rounded-xl bg-blue-600 text-white font-semibold text-sm">Tutti</button>
        <button class="px-4 py-2 rounded-xl bg-gray-800 border border-gray-700 text-gray-300 font-semibold text-sm hover:bg-gray-700">Carichi</button>
        <button class="px-4 py-2 rounded-xl bg-gray-800 border border-gray-700 text-gray-300 font-semibold text-sm hover:bg-gray-700">Scarichi</button>
    </div>

    {{-- Placeholder contenuto --}}
    <div class="bg-gray-800 border border-dashed border-gray-600 rounded-xl p-8 text-center">
        <svg class="w-12 h-12 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
        </svg>
        <p class="text-gray-400 text-lg font-medium">Storico movimenti in costruzione</p>
        <p class="text-gray-600 text-sm mt-1">Route: <code class="text-blue-400">{{ $routeName }}</code></p>
    </div>

</div>
@endsection
