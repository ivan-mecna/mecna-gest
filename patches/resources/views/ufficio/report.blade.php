@extends('layouts.ufficio')
@section('title', 'Report')

@section('content')
<div class="space-y-5">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Report</h1>
        <p class="text-sm text-gray-500 mt-0.5">Analisi e statistiche magazzino</p>
    </div>

    {{-- Card report placeholder --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach([
            ['title' => 'Giacenze attuali',        'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            ['title' => 'Movimenti per periodo',   'icon' => 'M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4'],
            ['title' => 'Articoli sotto soglia',   'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
            ['title' => 'Consumi per categoria',   'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
            ['title' => 'Storico ordini',          'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
            ['title' => 'Prestiti utensili',       'icon' => 'M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z'],
        ] as $r)
        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-md transition-shadow cursor-pointer">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $r['icon'] }}"/>
                    </svg>
                </div>
                <span class="font-semibold text-gray-800 text-sm">{{ $r['title'] }}</span>
            </div>
            <div class="h-16 bg-gray-50 rounded-lg flex items-center justify-center text-xs text-gray-400">
                Grafico in costruzione
            </div>
        </div>
        @endforeach
    </div>

    <div class="bg-white border border-dashed border-gray-300 rounded-xl p-6 text-center shadow-sm">
        <p class="text-gray-400 text-sm">Route: <code class="text-blue-600">{{ $routeName }}</code></p>
    </div>

</div>
@endsection
