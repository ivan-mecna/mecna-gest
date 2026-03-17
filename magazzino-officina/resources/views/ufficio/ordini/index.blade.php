@extends('layouts.ufficio')

@section('title', 'Ordini')
@section('page-icon', '🛒')
@section('page-title', 'Ordini acquisto')

@section('page-actions')
  <a href="{{ route('ufficio.ordini.create') }}" class="btn btn-primary">+ Nuovo ordine</a>
@endsection

@section('content')

{{-- Filtri --}}
<form method="GET" action="{{ route('ufficio.ordini.index') }}">
  <div class="filter-bar" style="border-radius:var(--radius-lg) var(--radius-lg) 0 0;">
    <select name="stato" class="form-control" style="max-width:200px;">
      <option value="">Tutti gli stati</option>
      <option value="bozza"             {{ request('stato')=='bozza'             ? 'selected':'' }}>Bozza</option>
      <option value="inviato"           {{ request('stato')=='inviato'           ? 'selected':'' }}>Inviato</option>
      <option value="ricevuto_parziale" {{ request('stato')=='ricevuto_parziale' ? 'selected':'' }}>Ricevuto parziale</option>
      <option value="ricevuto"          {{ request('stato')=='ricevuto'          ? 'selected':'' }}>Ricevuto</option>
      <option value="annullato"         {{ request('stato')=='annullato'         ? 'selected':'' }}>Annullato</option>
    </select>
    <input type="text" name="fornitore" value="{{ request('fornitore') }}"
           class="form-control" placeholder="Fornitore..." style="max-width:220px;">
    <button type="submit" class="btn btn-primary btn-sm">Filtra</button>
    @if(request()->hasAny(['stato','fornitore']))
    <a href="{{ route('ufficio.ordini.index') }}" class="btn btn-ghost btn-sm">Azzera</a>
    @endif
  </div>
</form>

<div class="table-wrap" style="border-radius:0 0 var(--radius-lg) var(--radius-lg);">
  <table class="mecna-table">
    <thead>
      <tr>
        <th>N° Ordine</th>
        <th>Fornitore</th>
        <th>Data creazione</th>
        <th>Data prevista</th>
        <th style="text-align:center">Articoli</th>
        <th>Stato</th>
        <th>Azioni</th>
      </tr>
    </thead>
    <tbody>
      @forelse($ordini as $ordine)
      <tr>
        <td>
          <span class="mono text-accent" style="font-weight:700;">{{ $ordine->numero }}</span>
        </td>
        <td>{{ $ordine->fornitore }}</td>
        <td class="text-muted" style="font-size:0.85rem;">{{ $ordine->created_at->format('d/m/Y') }}</td>
        <td class="text-muted" style="font-size:0.85rem;">
          {{ $ordine->data_prevista?->format('d/m/Y') ?? '—' }}
        </td>
        <td style="text-align:center;font-family:var(--font-mono);">
          {{ $ordine->righe->count() }}
        </td>
        <td>
          <span class="badge {{ $ordine->stato_badge_class }}">
            {{ str_replace('_',' ',strtoupper($ordine->stato)) }}
          </span>
        </td>
        <td>
          <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <a href="{{ route('ufficio.ordini.show', $ordine) }}" class="btn btn-ghost btn-sm">Dettaglio</a>

            @if($ordine->stato === 'bozza')
            <button class="btn btn-secondary btn-sm"
                    onclick="aggiornaStato({{ $ordine->id }}, 'inviato', this)">Invia</button>
            @endif

            @if(in_array($ordine->stato, ['inviato','ricevuto_parziale']))
            <a href="{{ route('ufficio.ordini.show', $ordine) }}#ricezione" class="btn btn-primary btn-sm">
              Ricevi merce
            </a>
            @endif
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="7" style="text-align:center;padding:30px;color:var(--text-muted);">
          Nessun ordine trovato
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>

  @if($ordini->hasPages())
  <div class="pagination-wrap">{{ $ordini->links() }}</div>
  @endif
</div>
@endsection

@push('scripts')
<script>
async function aggiornaStato(id, stato, btn) {
  btn.disabled = true;
  try {
    const r = await fetch(`/ufficio/ordini/${id}/stato`, {
      method: 'PATCH',
      headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
      body: JSON.stringify({ stato })
    });
    const data = await r.json();
    if (data.success) location.reload();
    else alert(data.message);
  } catch(e) { alert('Errore'); btn.disabled = false; }
}
</script>
@endpush
