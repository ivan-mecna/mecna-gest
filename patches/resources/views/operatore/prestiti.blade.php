@extends('layouts.officina')
@section('title', 'Prestiti Utensili')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-white">Prestiti utensili</h1>
        <button class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold px-4 py-2 rounded-xl flex items-center gap-2 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nuovo prestito
        </button>
    </div>

    {{-- Tabs --}}
    <div class="flex gap-2">
        <button class="px-4 py-2 rounded-xl bg-yellow-600 text-white font-semibold text-sm">In corso</button>
        <button class="px-4 py-2 rounded-xl bg-gray-800 border border-gray-700 text-gray-300 font-semibold text-sm hover:bg-gray-700">Rientrati</button>
        <button class="px-4 py-2 rounded-xl bg-gray-800 border border-gray-700 text-gray-300 font-semibold text-sm hover:bg-gray-700">Tutti</button>
    </div>

    {{-- Placeholder contenuto --}}
    <div class="bg-gray-800 border border-dashed border-gray-600 rounded-xl p-8 text-center">
        <svg class="w-12 h-12 text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
        </svg>
        <p class="text-gray-400 text-lg font-medium">Gestione prestiti in costruzione</p>
        <p class="text-gray-600 text-sm mt-1">Route: <code class="text-blue-400">{{ $routeName }}</code></p>
    </div>

</div>
@endsection
