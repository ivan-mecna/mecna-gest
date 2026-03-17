@extends('layouts.ufficio')
@section('title', 'Dashboard Ufficio')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Ufficio</h1>
        <p class="text-gray-500 text-sm mt-1">Benvenuto, <strong>{{ auth()->user()->name }}</strong> — {{ now()->isoFormat('dddd D MMMM YYYY') }}</p>
    </div>

    {{-- KPI cards placeholder --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([
            ['label' => 'Articoli totali',     'value' => '—', 'sub' => 'in catalogo',      'color' => 'text-blue-600',   'bg' => 'bg-blue-50'],
            ['label' => 'Articoli sotto soglia','value' => '—', 'sub' => 'da riordinare',    'color' => 'text-red-600',    'bg' => 'bg-red-50'],
            ['label' => 'Ordini aperti',        'value' => '—', 'sub' => 'bozza + inviati',  'color' => 'text-amber-600',  'bg' => 'bg-amber-50'],
            ['label' => 'Movimenti (30gg)',     'value' => '—', 'sub' => 'carichi + scarichi','color' => 'text-green-600',  'bg' => 'bg-green-50'],
        ] as $card)
        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
            <div class="text-3xl font-bold {{ $card['color'] }}">{{ $card['value'] }}</div>
            <div class="text-sm font-medium text-gray-700 mt-1">{{ $card['label'] }}</div>
            <div class="text-xs text-gray-400">{{ $card['sub'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Placeholder --}}
    <div class="bg-white border border-dashed border-gray-300 rounded-xl p-8 text-center shadow-sm">
        <p class="text-gray-500 font-medium">Contenuto dashboard in costruzione</p>
        <p class="text-gray-400 text-sm mt-1">Route: <code class="text-blue-600">{{ $routeName }}</code></p>
    </div>

</div>
@endsection
