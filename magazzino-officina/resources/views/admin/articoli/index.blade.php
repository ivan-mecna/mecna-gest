@extends('layouts.ufficio')

@section('title', 'Articoli')
@section('page-icon', '🗃️')
@section('page-title', 'Anagrafica articoli')

@section('page-actions')
  <a href="{{ route('admin.articoli.create') }}" class="btn btn-primary">+ Nuovo articolo</a>
@endsection

@section('content')

<form method="GET" action="{{ route('admin.articoli.index') }}">
  <div class="filter-bar" style="border-radius:var(--radius-lg) var(--radius-lg) 0 0;">
    <input type="text" name="cerca" value="{{ request('cerca') }}" class="form-control"
           placeholder="Codice o descrizione..." style="max-width:300px;">
    <button type="submit" class="btn btn-primary btn-sm">Filtra</button>
    @if(request('cerca'))
    <a href="{{ route('admin.articoli.index') }}" class="btn btn-ghost btn-sm">Azzera</a>
    @endif
  </div>
</form>

<div class="table-wrap" style="border-radius:0 0 var(--radius-lg) var(--radius-lg);">
  <table class="mecna-table">
    <thead>
      <tr>
        <th>Codice</th>
        <th>Descrizione</th>
        <th>Categoria</th>
        <th>Posizione</th>
        <th style="text-align:right">Giacenza</th>
        <th>Stato</th>
        <th>Azioni</th>
      </tr>
    </thead>
    <tbody>
      @forelse($articoli as $art)
      <tr style="{{ !$art->attivo ? 'opacity:0.5;' : '' }}">
        <td class="mono text-accent">{{ $art->codice }}</td>
        <td>{{ $art->descrizione }}</td>
        <td><span class="badge badge-muted">{{ $art->categoria?->nome }}</span></td>
        <td class="text-muted mono" style="font-size:0.82rem;">{{ $art->posizione ?? '—' }}</td>
        <td style="text-align:right;font-family:var(--font-mono);">{{ number_format($art->giacenza, 0) }}</td>
        <td>
          @if(!$art->attivo)
          <span class="badge badge-muted">DISATTIVO</span>
          @else
          <span class="badge badge-{{ ['ok'=>'green','warning'=>'orange','critico'=>'red','zero'=>'muted'][$art->stato_giacenza] }}">
            {{ strtoupper($art->stato_giacenza) }}
          </span>
          @endif
        </td>
        <td>
          <div style="display:flex;gap:6px;">
            <a href="{{ route('admin.articoli.edit', $art) }}" class="btn btn-ghost btn-sm">Modifica</a>
            @if($art->attivo)
            <form method="POST" action="{{ route('admin.articoli.destroy', $art) }}" style="display:inline;" onsubmit="return confirm('Disattivare questo articolo?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">Disattiva</button>
            </form>
            @endif
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="7" style="text-align:center;padding:30px;color:var(--text-muted);">Nessun articolo</td></tr>
      @endforelse
    </tbody>
  </table>
  @if($articoli->hasPages())
  <div class="pagination-wrap">{{ $articoli->links() }}</div>
  @endif
</div>
@endsection
