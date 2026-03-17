@extends('layouts.ufficio')
@section('title', 'Categorie')

@section('content')
<div class="space-y-5">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Categorie</h1>
            <p class="text-sm text-gray-500 mt-0.5">Organizzazione articoli per categoria</p>
        </div>
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg flex items-center gap-1.5 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nuova categoria
        </button>
    </div>

    {{-- Filtro tipo --}}
    <div class="flex gap-2">
        @foreach(['Tutte', 'Utensile', 'Viteria', 'Consumabile'] as $t)
        <button class="px-3 py-1.5 rounded-full text-xs font-semibold {{ $loop->first ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">{{ $t }}</button>
        @endforeach
    </div>

    {{-- Placeholder --}}
    <div class="bg-white border border-dashed border-gray-300 rounded-xl p-10 text-center shadow-sm">
        <p class="text-gray-500 font-medium">Gestione categorie in costruzione</p>
        <p class="text-gray-400 text-sm mt-1">Route: <code class="text-blue-600">{{ $routeName }}</code></p>
    </div>

</div>
@endsection
