<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Magazzino') — MECNA</title>
<link rel="stylesheet" href="{{ asset('css/mecna.css') }}">
@stack('head')
</head>
<body>

@component('components.flash') @endcomponent

<div class="shell">

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="logo-text">MECNA</div>
      <div class="logo-sub">Magazzino</div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section-label">Magazzino</div>

      <a href="{{ route('ufficio.giacenze') }}"
         class="nav-item {{ request()->routeIs('ufficio.giacenze') ? 'active' : '' }}">
        <span class="nav-icon">📦</span> Giacenze
      </a>

      <a href="{{ route('ufficio.ordini.index') }}"
         class="nav-item {{ request()->routeIs('ufficio.ordini*') ? 'active' : '' }}">
        <span class="nav-icon">🛒</span> Ordini
      </a>

      <a href="{{ route('ufficio.report') }}"
         class="nav-item {{ request()->routeIs('ufficio.report') ? 'active' : '' }}">
        <span class="nav-icon">📊</span> Report
      </a>

      <div class="nav-separator"></div>

      <a href="{{ route('operatore.prestiti') }}"
         class="nav-item {{ request()->routeIs('operatore.prestiti*') ? 'active' : '' }}">
        <span class="nav-icon">🔧</span> Utensili
      </a>

      @if(auth()->user()->ruolo === 'admin')
      <div class="nav-separator"></div>
      <div class="nav-section-label">Admin</div>

      <a href="{{ route('admin.dashboard') }}"
         class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <span class="nav-icon">⚙️</span> Dashboard Admin
      </a>

      <a href="{{ route('admin.utenti.index') }}"
         class="nav-item {{ request()->routeIs('admin.utenti*') ? 'active' : '' }}">
        <span class="nav-icon">👥</span> Utenti
      </a>

      <a href="{{ route('admin.articoli.index') }}"
         class="nav-item {{ request()->routeIs('admin.articoli*') ? 'active' : '' }}">
        <span class="nav-icon">🗃️</span> Articoli
      </a>

      <a href="{{ route('admin.categorie.index') }}"
         class="nav-item {{ request()->routeIs('admin.categorie*') ? 'active' : '' }}">
        <span class="nav-icon">🏷️</span> Categorie
      </a>
      @endif
    </nav>

    <div class="sidebar-footer">
      <div class="user-info">
        <div class="user-avatar">
          {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
        </div>
        <div>
          <div class="user-name">{{ auth()->user()->name }}</div>
          <div class="user-role">{{ strtoupper(auth()->user()->ruolo) }}</div>
        </div>
      </div>
      <form method="POST" action="{{ route('logout') }}" style="margin-top:10px;">
        @csrf
        <button type="submit" class="btn btn-ghost btn-sm w-full">Esci</button>
      </form>
    </div>
  </aside>

  <!-- Main -->
  <div class="main-content">
    <div class="page-header">
      <h1 class="page-title">
        @yield('page-icon', '')
        @yield('page-title', 'Magazzino')
      </h1>
      <div style="display:flex;gap:8px;align-items:center;">
        @yield('page-actions')
      </div>
    </div>

    <div class="page-body">
      @yield('content')
    </div>
  </div>

</div>

@stack('scripts')
</body>
</html>
