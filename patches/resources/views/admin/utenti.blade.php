@extends('layouts.ufficio')
@section('title', 'Gestione Utenti')

@section('content')
<div class="space-y-5">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Utenti</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gestione account e ruoli</p>
        </div>
        <button class="bg-purple-600 hover:bg-purple-700 text-white text-sm font-semibold px-4 py-2 rounded-lg flex items-center gap-1.5 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nuovo utente
        </button>
    </div>

    {{-- Filtro ruolo --}}
    <div class="flex gap-2">
        @foreach(['Tutti', 'Admin', 'Ufficio', 'Operatore'] as $r)
        <button class="px-3 py-1.5 rounded-full text-xs font-semibold {{ $loop->first ? 'bg-purple-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">{{ $r }}</button>
        @endforeach
    </div>

    {{-- Placeholder --}}
    <div class="bg-white border border-dashed border-gray-300 rounded-xl p-10 text-center shadow-sm">
        <p class="text-gray-500 font-medium">Lista utenti in costruzione</p>
        <p class="text-gray-400 text-sm mt-1">Route: <code class="text-blue-600">{{ $routeName }}</code></p>
    </div>

</div>
@endsection
