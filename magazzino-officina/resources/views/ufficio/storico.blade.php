@extends('layouts.ufficio')

@section('title', 'Storico — '.$articolo->codice)
@section('page-icon', '📋')
@section('page-title', 'Storico movimenti')

@section('page-actions')
  <a href="{{ route('ufficio.giacenze') }}" class="btn btn-ghost btn-sm">← Giacenze</a>
@endsection

@section('content')

<div class="card" style="margin-bottom:20px;">
  <div class="card-body">
    <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
      <div>
        <div style="font-family:var(--font-mono);font-size:0.85rem;color:var(--accent)">{{ $articolo->codice }}</div>
        <div style="font-size:1.2rem;font-weight:700;">{{ $articolo->descrizione }}</div>
      </div>
      <div style="margin-left:auto;text-align:right;">
        <div style="font-size:0.75rem;color:var(--text-muted);text-transform:uppercase;">Giacenza attuale</div>
        <div class="giacenza-val stato-{{ $articolo->stato_giacenza }}" style="font-size:1.8rem;">
          {{ number_format($articolo->giacenza, 3) }} {{ $articolo->unita_misura }}
        </div>
      </div>
    </div>
  </div>
</div>

<div class="table-wrap">
  <table class="mecna-table">
    <thead>
      <tr>
        <th>Data/ora</th>
        <th>Tipo</th>
        <th style="text-align:right">Quantità</th>
        <th style="text-align:right">Giacenza dopo</th>
        <th>Causale</th>
        <th>Operatore</th>
      </tr>
    </thead>
    <tbody>
      @forelse($movimenti as $mov)
      <tr>
        <td class="mono" style="font-size:0.82rem;color:var(--text-muted)">
          {{ $mov->created_at->format('d/m/Y H:i') }}
        </td>
        <td>
          <span class="badge {{ $mov->tipo === 'carico' ? 'badge-green' : 'badge-red' }}">
            {{ $mov->tipo === 'carico' ? '↑ CARICO' : '↓ SCARICO' }}
          </span>
        </td>
        <td style="text-align:right;font-family:var(--font-mono);font-weight:700;">
          {{ $mov->tipo === 'carico' ? '+' : '-' }}{{ number_format($mov->quantita, 3) }}
        </td>
        <td style="text-align:right;font-family:var(--font-mono);color:var(--text-muted);">
          {{ number_format($mov->giacenza_dopo, 3) }}
        </td>
        <td style="font-size:0.85rem;">{{ $mov->causale ?? '—' }}</td>
        <td style="font-size:0.85rem;color:var(--text-muted);">{{ $mov->utente->name }}</td>
      </tr>
      @empty
      <tr>
        <td colspan="6" style="text-align:center;padding:30px;color:var(--text-muted);">
          Nessun movimento registrato
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>

  @if($movimenti->hasPages())
  <div class="pagination-wrap">{{ $movimenti->links() }}</div>
  @endif
</div>
@endsection
