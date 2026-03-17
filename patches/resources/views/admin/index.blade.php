@extends('layouts.ufficio')
@section('title', 'Pannello Admin')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Pannello Amministrazione</h1>
        <p class="text-sm text-gray-500 mt-0.5">Gestione completa del sistema</p>
    </div>

    {{-- Accesso rapido --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach([
            ['route' => 'admin.utenti',       'label' => 'Utenti',       'sub' => 'Gestisci operatori e ruoli',       'color' => 'text-purple-600', 'bg' => 'bg-purple-50', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
            ['route' => 'admin.categorie',    'label' => 'Categorie',    'sub' => 'Gestisci categorie articoli',      'color' => 'text-blue-600',   'bg' => 'bg-blue-50',   'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
            ['route' => 'admin.impostazioni', 'label' => 'Impostazioni', 'sub' => 'Configurazione sistema',           'color' => 'text-gray-600',   'bg' => 'bg-gray-50',   'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
        ] as $item)
        <a href="{{ route($item['route']) }}"
           class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col gap-3">
            <div class="w-10 h-10 {{ $item['bg'] }} rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 {{ $item['color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-gray-900 text-sm">{{ $item['label'] }}</p>
                <p class="text-xs text-gray-500 mt-0.5">{{ $item['sub'] }}</p>
            </div>
        </a>
        @endforeach
    </div>

    <div class="bg-white border border-dashed border-gray-300 rounded-xl p-6 text-center shadow-sm">
        <p class="text-gray-400 text-sm">Route: <code class="text-blue-600">{{ $routeName }}</code></p>
    </div>

</div>
@endsection
