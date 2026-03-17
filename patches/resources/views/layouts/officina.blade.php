<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="theme-color" content="#111827">
    <title>@yield('title', 'Magazzino Officina')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Font minimo 18px per uso touch/operatori */
        body { font-size: 18px; }
        .btn-touch {
            min-height: 52px;
            min-width: 52px;
        }
    </style>
</head>
<body class="bg-gray-900 text-white min-h-screen flex flex-col" x-data>

    {{-- ─── HEADER ─────────────────────────────────────────────────────────── --}}
    <header class="bg-gray-800 border-b border-gray-700 px-4 py-3 flex items-center justify-between sticky top-0 z-50 shadow-lg">

        {{-- Logo + titolo --}}
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 bg-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <div class="leading-tight">
                <span class="font-bold text-white text-lg block">Magazzino</span>
                <span class="text-gray-400 text-sm block">Officina</span>
            </div>
        </div>

        {{-- Utente + Logout --}}
        <div class="flex items-center gap-3">
            <div class="text-right hidden sm:block">
                <span class="text-white font-semibold block text-base leading-tight">{{ auth()->user()->name }}</span>
                <span class="text-gray-400 text-sm capitalize block">{{ auth()->user()->ruolo }}</span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="btn-touch bg-red-600 hover:bg-red-700 active:bg-red-800 text-white font-bold
                               py-2 px-4 rounded-xl transition-colors flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span class="hidden sm:inline">Esci</span>
                </button>
            </form>
        </div>
    </header>

    {{-- ─── NAVIGATION (touch-friendly) ──────────────────────────────────── --}}
    <nav class="bg-gray-800 border-b border-gray-700 px-2 py-2 flex gap-1 overflow-x-auto">

        @php
            $navItems = [
                ['route' => 'operatore.index',     'label' => 'Home',       'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['route' => 'operatore.magazzino', 'label' => 'Magazzino',  'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                ['route' => 'operatore.movimenti', 'label' => 'Movimenti',  'icon' => 'M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4'],
                ['route' => 'operatore.prestiti',  'label' => 'Prestiti',   'icon' => 'M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z'],
            ];
        @endphp

        @foreach($navItems as $item)
            <a href="{{ route($item['route']) }}"
               class="flex-shrink-0 px-4 py-3 rounded-xl font-semibold transition-colors btn-touch flex items-center gap-2 whitespace-nowrap
                      {{ request()->routeIs($item['route']) ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 active:bg-gray-600' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                </svg>
                {{ $item['label'] }}
            </a>
        @endforeach

        {{-- Link ufficio se admin --}}
        @if(auth()->user()->ruolo === 'admin' || auth()->user()->ruolo === 'ufficio')
        <a href="{{ route('ufficio.index') }}"
           class="flex-shrink-0 px-4 py-3 rounded-xl font-semibold transition-colors btn-touch flex items-center gap-2 whitespace-nowrap
                  text-gray-400 hover:bg-gray-700 border border-dashed border-gray-600 ml-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Ufficio
        </a>
        @endif
    </nav>

    {{-- ─── FLASH MESSAGES ────────────────────────────────────────────────── --}}
    @if(session('success'))
        <div class="bg-green-700 border-b border-green-600 text-white px-4 py-3 flex items-center gap-2"
             x-data="{ show: true }" x-show="show" x-transition>
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
            <button @click="show = false" class="ml-auto p-1 rounded hover:bg-green-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-800 border-b border-red-700 text-white px-4 py-3 flex items-center gap-2"
             x-data="{ show: true }" x-show="show" x-transition>
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('error') }}</span>
            <button @click="show = false" class="ml-auto p-1 rounded hover:bg-red-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    {{-- ─── MAIN CONTENT ───────────────────────────────────────────────────── --}}
    <main class="flex-1 p-4">
        @yield('content')
    </main>

    {{-- ─── FOOTER ─────────────────────────────────────────────────────────── --}}
    <footer class="bg-gray-800 border-t border-gray-700 px-4 py-2 text-center text-gray-500 text-sm">
        Magazzino Officina &copy; {{ date('Y') }}
    </footer>

</body>
</html>
