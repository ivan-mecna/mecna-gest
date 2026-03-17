@extends('layouts.ufficio')
@section('title', 'Impostazioni')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Impostazioni</h1>
        <p class="text-sm text-gray-500 mt-0.5">Configurazione generale del sistema</p>
    </div>

    {{-- Sezioni placeholder --}}
    <div class="grid gap-4">
        @foreach([
            ['title' => 'Generale',        'desc' => 'Nome azienda, lingua, fuso orario'],
            ['title' => 'Notifiche',       'desc' => 'Email alert sotto-soglia, avvisi scadenza ordini'],
            ['title' => 'Backup database', 'desc' => 'Esporta / importa dati'],
            ['title' => 'Audit log',       'desc' => 'Registro attività utenti'],
        ] as $section)
        <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm flex items-center justify-between">
            <div>
                <p class="font-semibold text-gray-900 text-sm">{{ $section['title'] }}</p>
                <p class="text-xs text-gray-500 mt-0.5">{{ $section['desc'] }}</p>
            </div>
            <button class="text-sm text-blue-600 hover:underline font-medium">Configura</button>
        </div>
        @endforeach
    </div>

    <div class="bg-white border border-dashed border-gray-300 rounded-xl p-6 text-center shadow-sm">
        <p class="text-gray-400 text-sm">Route: <code class="text-blue-600">{{ $routeName }}</code></p>
    </div>

</div>
@endsection
