@extends('layouts.ufficio')

@section('title', 'Ordine '.$ordine->numero)
@section('page-icon', '📋')
@section('page-title', 'Ordine '.$ordine->numero)

@section('page-actions')
  <a href="{{ route('ufficio.ordini.index') }}" class="btn btn-ghost btn-sm">← Ordini</a>

  @if($ordine->stato === 'bozza')
  <button class="btn btn-primary btn-sm" onclick="aggiornaStato('inviato')">📤 Invia ordine</button>
  @endif

  @if(auth()->user()->isAdmin() && in_array($ordine->stato, ['bozza','inviato']))
  <button class="btn btn-danger btn-sm" onclick="aggiornaStato('annullato')">✕ Annulla</button>
  @endif
@endsection

@section('content')
<div x-data="showOrdine()">

{{-- Header ordine --}}
<div class="card" style="margin-bottom:20px;">
  <div class="card-body">
    <div style="display:flex;flex-wrap:wrap;gap:20px;align-items:flex-start;">
      <div style="flex:1;min-width:200px;">
        <div style="font-size:0.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.1em;">Fornitore</div>
        <div style="font-size:1.2rem;font-weight:700;">{{ $ordine->fornitore }}</div>
      </div>
      <div>
        <div style="font-size:0.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.1em;">Stato</div>
        <span class="badge {{ $ordine->stato_badge_class }}" style="font-size:0.85rem;padding:4px 12px;">
          {{ str_replace('_',' ',strtoupper($ordine->stato)) }}
        </span>
      </div>
      <div>
        <div style="font-size:0.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.1em;">Creato</div>
        <div>{{ $ordine->created_at->format('d/m/Y H:i') }}</div>
      </div>
      @if($ordine->data_prevista)
      <div>
        <div style="font-size:0.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.1em;">Data prevista</div>
        <div>{{ $ordine->data_prevista->format('d/m/Y') }}</div>
      </div>
      @endif
      <div>
        <div style="font-size:0.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.1em;">Creato da</div>
        <div>{{ $ordine->utente->name }}</div>
      </div>
    </div>
    @if($ordine->note)
    <div style="margin-top:14px;padding:12px;background:var(--surface2);border-radius:var(--radius);font-size:0.875rem;color:var(--text-muted);">
      📝 {{ $ordine->note }}
    </div>
    @endif
  </div>
</div>

{{-- Tabella righe --}}
<div class="card" style="margin-bottom:20px;">
  <div class="card-header"><span class="card-title">Righe ordine</span></div>
  <table class="mecna-table">
    <thead>
      <tr>
        <th>Codice</th>
        <th>Descrizione</th>
        <th style="text-align:right">Ordinato</th>
        <th style="text-align:right">Ricevuto</th>
        <th style="min-width:120px">Avanzamento</th>
        <th>Stato riga</th>
      </tr>
    </thead>
    <tbody>
      @foreach($ordine->righe as $riga)
      <tr>
        <td class="mono text-accent" style="font-size:0.82rem;">{{ $riga->articolo->codice }}</td>
        <td>{{ $riga->articolo->descrizione }}</td>
        <td style="text-align:right;font-family:var(--font-mono);">{{ number_format($riga->quantita_ordinata, 0) }}</td>
        <td style="text-align:right;font-family:var(--font-mono);">{{ number_format($riga->quantita_ricevuta, 0) }}</td>
        <td>
          <div class="progress-bar">
            <div class="progress-fill {{ $riga->percentuale < 100 && $riga->percentuale > 0 ? 'partial' : ($riga->percentuale == 0 ? 'zero' : '') }}"
                 style="width:{{ $riga->percentuale }}%"></div>
          </div>
          <div style="font-size:0.72rem;color:var(--text-muted);margin-top:2px;">{{ $riga->percentuale }}%</div>
        </td>
        <td>
          @php
            $cls = $riga->stato_riga === 'completa' ? 'badge-green' : ($riga->stato_riga === 'parziale' ? 'badge-orange' : 'badge-muted');
          @endphp
          <span class="badge {{ $cls }}">{{ strtoupper($riga->stato_riga) }}</span>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

{{-- Sezione ricezione merce --}}
@if(in_array($ordine->stato, ['inviato','ricevuto_parziale']))
<div class="card" style="margin-bottom:20px;" id="ricezione">
  <div class="card-header">
    <span class="card-title">📥 Ricezione merce</span>
  </div>
  <div class="card-body">
    <div style="display:flex;flex-direction:column;gap:10px;" id="ricezione-form">
      @foreach($ordine->righe as $riga)
      @php $mancante = $riga->getQuantitaMancante(); @endphp
      @if($mancante > 0)
      <div style="display:flex;align-items:center;gap:14px;padding:12px;background:var(--surface2);border-radius:var(--radius);">
        <div style="flex:1;">
          <div class="mono text-accent" style="font-size:0.82rem;">{{ $riga->articolo->codice }}</div>
          <div>{{ $riga->articolo->descrizione }}</div>
          <div style="font-size:0.8rem;color:var(--text-muted);">
            Ordinato: {{ $riga->quantita_ordinata }} | Già ricevuto: {{ $riga->quantita_ricevuta }} | Mancante: {{ $mancante }}
          </div>
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
          <label style="font-size:0.78rem;color:var(--text-muted);">Ricevo oggi:</label>
          <input type="number" name="righe[{{ $riga->id }}]" id="riga-{{ $riga->id }}"
                 value="{{ $mancante }}" min="0" step="0.001"
                 class="form-control mono" style="width:90px;text-align:right;">
        </div>
      </div>
      @endif
      @endforeach
    </div>

    <div style="margin-top:16px;text-align:right;">
      <button class="btn btn-primary"
              @click="confermaRicezione"
              :disabled="loading">
        <span x-show="!loading">✓ Conferma ricezione</span>
        <span x-show="loading">Registrazione...</span>
      </button>
    </div>

    <div x-show="feedbackMsg" x-cloak
         :class="feedbackOk ? 'flash success' : 'flash error'"
         style="position:fixed;top:16px;right:16px;z-index:9999;"
         x-text="feedbackMsg">
    </div>
  </div>
</div>
@endif

{{-- Storico movimenti --}}
@if($movimentiOrdine->isNotEmpty())
<div class="card">
  <div class="card-header"><span class="card-title">Movimenti generati</span></div>
  <table class="mecna-table">
    <thead>
      <tr><th>Data</th><th>Articolo</th><th style="text-align:right">Qty</th><th>Operatore</th></tr>
    </thead>
    <tbody>
      @foreach($movimentiOrdine as $mov)
      <tr>
        <td class="mono text-muted" style="font-size:0.82rem;">{{ $mov->created_at->format('d/m/Y H:i') }}</td>
        <td>
          <span class="mono text-accent" style="font-size:0.82rem;">{{ $mov->articolo->codice }}</span>
          <span style="font-size:0.875rem;margin-left:6px;">{{ $mov->articolo->descrizione }}</span>
        </td>
        <td style="text-align:right;font-family:var(--font-mono);color:var(--green);">
          +{{ number_format($mov->quantita, 0) }}
        </td>
        <td class="text-muted" style="font-size:0.85rem;">{{ $mov->utente->name }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endif

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
function showOrdine() {
  return {
    loading: false,
    feedbackMsg: '',
    feedbackOk: true,

    async confermaRicezione() {
      this.loading = true;
      const righe = [];
      document.querySelectorAll('#ricezione-form input[type=number]').forEach(input => {
        const id  = input.id.replace('riga-', '');
        const qty = parseFloat(input.value) || 0;
        if (qty > 0) righe.push({ id: parseInt(id), quantita_ricevuta: qty });
      });

      if (!righe.length) { this.showFeedback('Nessuna quantità inserita', false); this.loading = false; return; }

      try {
        const r = await fetch('{{ route("ufficio.ordini.ricevi", $ordine) }}', {
          method: 'POST',
          headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
          body: JSON.stringify({ righe })
        });
        const data = await r.json();
        if (data.success) {
          this.showFeedback(data.message, true);
          setTimeout(() => location.reload(), 1800);
        } else {
          this.showFeedback(data.message || 'Errore', false);
        }
      } catch(e) {
        this.showFeedback('Errore di connessione', false);
      }
      this.loading = false;
    },

    showFeedback(msg, ok = true) {
      this.feedbackMsg = msg;
      this.feedbackOk = ok;
      setTimeout(() => this.feedbackMsg = '', 4000);
    }
  }
}

async function aggiornaStato(stato) {
  if (stato === 'annullato' && !confirm('Confermi annullamento ordine?')) return;
  if (stato === 'inviato' && !confirm('Confermi invio ordine al fornitore?')) return;
  try {
    const r = await fetch('{{ route("ufficio.ordini.stato", $ordine) }}', {
      method: 'PATCH',
      headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
      body: JSON.stringify({ stato })
    });
    const data = await r.json();
    if (data.success) location.reload();
    else alert(data.message);
  } catch(e) { alert('Errore'); }
}
</script>
@endpush
