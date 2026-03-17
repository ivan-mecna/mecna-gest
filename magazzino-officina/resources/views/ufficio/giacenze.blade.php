@extends('layouts.ufficio')

@section('title', 'Giacenze')
@section('page-icon', '📦')
@section('page-title', 'Giacenze magazzino')

@section('page-actions')
  <a href="{{ route('ufficio.export', request()->query()) }}" class="btn btn-secondary btn-sm">
    ⬇ Export CSV
  </a>
@endsection

@section('content')

{{-- Filtri --}}
<form method="GET" action="{{ route('ufficio.giacenze') }}">
  <div class="filter-bar" style="border-radius:var(--radius-lg) var(--radius-lg) 0 0;margin-bottom:0;">
    <input type="text" name="cerca" value="{{ request('cerca') }}"
           class="form-control" placeholder="Cerca codice o descrizione..."
           style="max-width:280px;">

    <select name="categoria" class="form-control" style="max-width:200px;">
      <option value="">Tutte le categorie</option>
      @foreach($categorie as $cat)
      <option value="{{ $cat->id }}" {{ request('categoria') == $cat->id ? 'selected' : '' }}>
        {{ $cat->nome }}
      </option>
      @endforeach
    </select>

    <select name="stato" class="form-control" style="max-width:160px;">
      <option value="">Tutti gli stati</option>
      <option value="ok"      {{ request('stato')=='ok'      ? 'selected' : '' }}>OK</option>
      <option value="warning" {{ request('stato')=='warning' ? 'selected' : '' }}>Warning</option>
      <option value="critico" {{ request('stato')=='critico' ? 'selected' : '' }}>Critico</option>
      <option value="zero"    {{ request('stato')=='zero'    ? 'selected' : '' }}>A zero</option>
    </select>

    <button type="submit" class="btn btn-primary btn-sm">Filtra</button>
    @if(request()->hasAny(['cerca','categoria','stato']))
    <a href="{{ route('ufficio.giacenze') }}" class="btn btn-ghost btn-sm">Azzera</a>
    @endif
  </div>
</form>

{{-- Tabella --}}
<div class="table-wrap" style="border-radius:0 0 var(--radius-lg) var(--radius-lg);">
  <table class="mecna-table">
    <thead>
      <tr>
        <th>Codice</th>
        <th>Descrizione</th>
        <th>Categoria</th>
        <th>Posizione</th>
        <th style="text-align:right">Giacenza</th>
        <th style="text-align:right">Minima</th>
        <th style="text-align:right">Ottimale</th>
        <th>UM</th>
        <th>Stato</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @forelse($articoli as $articolo)
      <tr>
        <td><span class="mono text-accent">{{ $articolo->codice }}</span></td>
        <td>{{ $articolo->descrizione }}</td>
        <td>
          @if($articolo->categoria)
          <span class="badge badge-muted">{{ $articolo->categoria->nome }}</span>
          @endif
        </td>
        <td class="mono text-muted" style="font-size:0.8rem;">{{ $articolo->posizione ?? '—' }}</td>
        <td style="text-align:right">
          <span class="giacenza-val stato-{{ $articolo->stato_giacenza }}">
            {{ number_format($articolo->giacenza, 0) }}
          </span>
        </td>
        <td style="text-align:right;color:var(--text-muted);font-family:var(--font-mono);font-size:0.85rem;">
          {{ number_format($articolo->scorta_minima, 0) }}
        </td>
        <td style="text-align:right;color:var(--text-muted);font-family:var(--font-mono);font-size:0.85rem;">
          {{ number_format($articolo->scorta_ottimale, 0) }}
        </td>
        <td class="text-muted" style="font-size:0.85rem;">{{ $articolo->unita_misura }}</td>
        <td>
          @php
            $statiLabel = ['ok'=>['OK','badge-green'],'warning'=>['WARNING','badge-orange'],'critico'=>['CRITICO','badge-red'],'zero'=>['ZERO','badge-muted']];
            [$label,$cls] = $statiLabel[$articolo->stato_giacenza] ?? ['?','badge-muted'];
          @endphp
          <span class="badge {{ $cls }}">{{ $label }}</span>
        </td>
        <td>
          <a href="{{ route('ufficio.storico', $articolo) }}" class="btn btn-ghost btn-sm">Storico</a>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="10" style="text-align:center;padding:30px;color:var(--text-muted);">
          Nessun articolo trovato
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>

  @if($articoli->hasPages())
  <div class="pagination-wrap">
    {{ $articoli->links() }}
  </div>
  @endif
</div>

{{-- Riepilogo --}}
<div style="display:flex;gap:10px;margin-top:14px;flex-wrap:wrap;">
  <span style="font-size:0.8rem;color:var(--text-muted)">
    Totale: <strong>{{ $articoli->total() }}</strong> articoli
  </span>
</div>
@endsection
