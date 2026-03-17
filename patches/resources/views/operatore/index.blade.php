@extends('layouts.officina')
@section('title', 'Dashboard Operatore')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-white">Ciao, {{ auth()->user()->name }}!</h1>
        <p class="text-gray-400 mt-1">Dashboard operatore — {{ now()->isoFormat('dddd D MMMM YYYY') }}</p>
    </div>

    {{-- Card statistiche placeholder --}}
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        @foreach([
            ['label' => 'Articoli attivi',    'value' => '—', 'color' => 'bg-blue-600'],
            ['label' => 'Sotto soglia',        'value' => '—', 'color' => 'bg-red-600'],
            ['label' => 'Movimenti oggi',      'value' => '—', 'color' => 'bg-green-600'],
            ['label' => 'Prestiti aperti',     'value' => '—', 'color' => 'bg-yellow-600'],
        ] as $card)
        <div class="bg-gray-800 border border-gray-700 rounded-xl p-4 flex flex-col gap-1">
            <span class="text-3xl font-bold text-white">{{ $card['value'] }}</span>
            <span class="text-sm text-gray-400">{{ $card['label'] }}</span>
            <div class="h-1 rounded {{ $card['color'] }} mt-1"></div>
        </div>
        @endforeach
    </div>

    {{-- Placeholder info --}}
    <div class="bg-gray-800 border border-dashed border-gray-600 rounded-xl p-6 text-center">
        <p class="text-gray-400 text-lg">Contenuto dashboard in costruzione</p>
        <p class="text-gray-600 text-sm mt-1">Route: <code class="text-blue-400">{{ $routeName }}</code></p>
    </div>

    {{-- Quick actions --}}
    <div class="grid grid-cols-2 gap-4">
        <a href="{{ route('operatore.magazzino') }}"
           class="bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white rounded-xl p-5 flex items-center gap-3 font-semibold transition-colors">
            <svg class="w-7 h-7 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            Vai al magazzino
        </a>
        <a href="{{ route('operatore.movimenti') }}"
           class="bg-gray-700 hover:bg-gray-600 active:bg-gray-500 text-white rounded-xl p-5 flex items-center gap-3 font-semibold transition-colors">
            <svg class="w-7 h-7 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
            </svg>
            Registra movimento
        </a>
    </div>

</div>
@endsection
