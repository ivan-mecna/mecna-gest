<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Magazzino') — MECNA</title>
<link rel="stylesheet" href="{{ asset('css/mecna.css') }}">
@stack('head')
</head>
<body>

@component('components.flash') @endcomponent

<div class="officina-layout">

  <!-- Header -->
  <header class="officina-header">
    <div class="logo">MECNA</div>
    <div class="screen-title">@yield('screen-title', '')</div>
    <div style="display:flex;align-items:center;gap:8px;margin-left:auto;">
      <span style="font-size:0.75rem;color:var(--text-muted);font-family:var(--font-mono)">
        {{ strtoupper(auth()->user()->name) }}
      </span>
      <span class="badge badge-{{ auth()->user()->ruolo === 'admin' ? 'accent' : (auth()->user()->ruolo === 'ufficio' ? 'blue' : 'green') }}">
        {{ strtoupper(auth()->user()->ruolo) }}
      </span>
    </div>
  </header>

  <!-- Body -->
  <main class="officina-body">
    @yield('content')
  </main>

  <!-- Bottom Navigation -->
  <nav class="bottom-nav">
    <a href="{{ route('operatore.index') }}"
       class="bottom-nav-item {{ request()->routeIs('operatore.index') ? 'active' : '' }}">
      <span class="nav-emoji">📦</span>
      <span>MAGAZZINO</span>
    </a>

    <a href="{{ route('operatore.prestiti') }}"
       class="bottom-nav-item {{ request()->routeIs('operatore.prestiti*') ? 'active' : '' }}">
      <span class="nav-emoji">🔧</span>
      <span>UTENSILI</span>
    </a>

    <form method="POST" action="{{ route('logout') }}" style="flex:1;display:flex;">
      @csrf
      <button type="submit" class="bottom-nav-item" style="width:100%;background:none;border:none;cursor:pointer;">
        <span class="nav-emoji">👤</span>
        <span>ESCI</span>
      </button>
    </form>
  </nav>

</div>

@stack('scripts')
</body>
</html>
