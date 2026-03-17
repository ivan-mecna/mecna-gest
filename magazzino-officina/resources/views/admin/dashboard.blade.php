@extends('layouts.ufficio')

@section('title', 'Admin Dashboard')
@section('page-icon', '⚙️')
@section('page-title', 'Pannello amministratore')

@section('content')

<div class="stats-grid" style="margin-bottom:24px;">
  <div class="stat-card accent">
    <div class="stat-label">Utenti attivi</div>
    <div class="stat-value">{{ $utentiAttivi }}</div>
    <div class="stat-sub">account abilitati</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Articoli totali</div>
    <div class="stat-value">{{ $totaleArticoli }}</div>
    <div class="stat-sub">{{ $sottoSoglia }} sotto soglia</div>
  </div>
  <div class="stat-card blue">
    <div class="stat-label">Movimenti oggi</div>
    <div class="stat-value">{{ $movimentiOggi }}</div>
    <div class="stat-sub">carichi e scarichi</div>
  </div>
  <div class="stat-card {{ $ordiniAperti > 0 ? 'orange' : 'green' }}">
    <div class="stat-label">Ordini aperti</div>
    <div class="stat-value">{{ $ordiniAperti }}</div>
    <div class="stat-sub">da evadere</div>
  </div>
</div>

{{-- Link rapidi --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;">

  <a href="{{ route('admin.utenti.index') }}" class="card" style="display:block;padding:0;text-decoration:none;">
    <div class="card-body">
      <div style="font-size:1.8rem;margin-bottom:8px;">👥</div>
      <div class="card-title">Gestione Utenti</div>
      <div style="font-size:0.85rem;color:var(--text-muted);margin-top:4px;">
        Crea, modifica ruoli, abilita/disabilita
      </div>
    </div>
  </a>

  <a href="{{ route('admin.articoli.index') }}" class="card" style="display:block;padding:0;text-decoration:none;">
    <div class="card-body">
      <div style="font-size:1.8rem;margin-bottom:8px;">🗃️</div>
      <div class="card-title">Anagrafica Articoli</div>
      <div style="font-size:0.85rem;color:var(--text-muted);margin-top:4px;">
        Aggiungi, modifica, disattiva articoli
      </div>
    </div>
  </a>

  <a href="{{ route('admin.categorie.index') }}" class="card" style="display:block;padding:0;text-decoration:none;">
    <div class="card-body">
      <div style="font-size:1.8rem;margin-bottom:8px;">🏷️</div>
      <div class="card-title">Categorie</div>
      <div style="font-size:0.85rem;color:var(--text-muted);margin-top:4px;">
        Gestisci categorie e tipi
      </div>
    </div>
  </a>

  <a href="{{ route('ufficio.report') }}" class="card" style="display:block;padding:0;text-decoration:none;">
    <div class="card-body">
      <div style="font-size:1.8rem;margin-bottom:8px;">📊</div>
      <div class="card-title">Report</div>
      <div style="font-size:0.85rem;color:var(--text-muted);margin-top:4px;">
        Analisi movimenti e giacenze
      </div>
    </div>
  </a>

</div>
@endsection
