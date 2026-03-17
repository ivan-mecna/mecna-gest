@extends('layouts.officina')

@section('title', 'Utensili')
@section('screen-title', 'PRESTITI UTENSILI')

@section('content')
<div x-data="utensili()" style="max-width:600px;margin:0 auto;">

  {{-- Sezione: Fuori officina --}}
  <h2 style="font-size:0.85rem;text-transform:uppercase;letter-spacing:0.12em;color:var(--text-muted);font-weight:700;margin-bottom:12px;">
    🔴 FUORI OFFICINA ({{ $fuori->count() }})
  </h2>

  @if($fuori->isEmpty())
    <div style="text-align:center;padding:20px;color:var(--text-muted);background:var(--surface2);border-radius:var(--radius-lg);margin-bottom:24px;">
      Nessun utensile fuori officina ✓
    </div>
  @else
    <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:24px;">
      @foreach($fuori as $prestito)
      <div class="articolo-card" style="display:flex;align-items:center;gap:14px;" id="prestito-{{ $prestito->id }}">
        <div style="flex:1;">
          <div class="art-code">{{ $prestito->articolo->codice }}</div>
          <div class="art-desc" style="font-size:1rem;">{{ $prestito->articolo->descrizione }}</div>
          <div style="font-size:0.8rem;color:var(--text-muted);margin-top:4px;">
            👤 {{ $prestito->utente->name }} — uscito {{ $prestito->data_uscita->format('d/m H:i') }}
          </div>
          @if($prestito->data_rientro_prevista)
          <div style="font-size:0.8rem;margin-top:2px;color:{{ $prestito->isScaduto() ? 'var(--red)' : 'var(--text-muted)' }}">
            📅 Rientro previsto: {{ $prestito->data_rientro_prevista->format('d/m/Y') }}
            @if($prestito->isScaduto()) ⚠ SCADUTO @endif
          </div>
          @endif
        </div>
        <button
          class="btn btn-success"
          style="min-width:100px;font-size:0.9rem;"
          @click="rientro({{ $prestito->id }})">
          ✓ RIENTRATO
        </button>
      </div>
      @endforeach
    </div>
  @endif

  {{-- Separatore --}}
  <div style="height:1px;background:var(--border);margin:20px 0;"></div>

  {{-- Sezione: Prenota utensile --}}
  <h2 style="font-size:0.85rem;text-transform:uppercase;letter-spacing:0.12em;color:var(--text-muted);font-weight:700;margin-bottom:12px;">
    🔧 PRELEVA UTENSILE
  </h2>

  <input
    type="text"
    class="scanner-input"
    placeholder="Cerca utensile per codice o nome..."
    x-model="queryUtensile"
    @input.debounce.500ms="cercaUtensile"
    @keyup.enter="cercaUtensile"
    style="margin-bottom:12px;"
    autocomplete="off"
  >

  <div x-show="utensile" x-cloak class="articolo-card">
    <div class="art-code" x-text="utensile?.codice"></div>
    <div class="art-desc" style="font-size:1rem;" x-text="utensile?.descrizione"></div>

    <div x-show="!utensile?.fuori" x-transition>
      <div style="color:var(--green);margin:8px 0;font-size:0.9rem;">✓ Disponibile in officina</div>
      <div style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;margin-top:12px;">
        <div class="form-group" style="flex:1;min-width:160px;">
          <label class="form-label">Rientro previsto (opz.)</label>
          <input type="date" x-model="dataRientro" class="form-control"
                 :min="new Date().toISOString().split('T')[0]">
        </div>
        <button class="touch-btn touch-btn-accent" style="min-width:140px;flex-shrink:0;"
                @click="preleva">
          📤 PRELEVO
        </button>
      </div>
    </div>

    <div x-show="utensile?.fuori" x-cloak x-transition
         style="margin-top:10px;padding:12px;background:var(--red-dim);border-radius:var(--radius);border:1px solid var(--red);">
      <div style="color:var(--red);font-weight:700;">⚠ Già fuori officina</div>
      <div style="font-size:0.85rem;color:var(--text-muted);margin-top:4px;" x-text="utensile?.info_fuori"></div>
    </div>
  </div>

  <div x-show="utensileNotFound" x-cloak x-transition
       style="padding:16px;background:var(--surface2);border-radius:var(--radius-lg);text-align:center;color:var(--text-muted);">
    Utensile non trovato
  </div>

  {{-- Lista utensili disponibili --}}
  @if($utensiliDisponibili->isNotEmpty())
  <div style="margin-top:20px;">
    <h3 style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.12em;color:var(--text-dim);margin-bottom:8px;">
      Tutti gli utensili disponibili
    </h3>
    <div style="display:flex;flex-direction:column;gap:6px;max-height:300px;overflow-y:auto;">
      @foreach($utensiliDisponibili as $u)
      <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 14px;background:var(--surface2);border-radius:var(--radius);">
        <div>
          <div style="font-family:var(--font-mono);font-size:0.8rem;color:var(--accent)">{{ $u->codice }}</div>
          <div style="font-size:0.9rem;">{{ $u->descrizione }}</div>
        </div>
        <button class="btn btn-ghost btn-sm"
                @click="selezionaUtensile({{ json_encode(['id'=>$u->id,'codice'=>$u->codice,'descrizione'=>$u->descrizione,'fuori'=>false]) }})">
          Seleziona
        </button>
      </div>
      @endforeach
    </div>
  </div>
  @endif

  <!-- Feedback -->
  <div x-show="feedback" x-cloak
       :class="feedbackOk ? 'flash success' : 'flash error'"
       style="position:fixed;top:16px;left:50%;transform:translateX(-50%);max-width:90%;z-index:999;"
       x-text="feedback">
  </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
function utensili() {
  return {
    queryUtensile: '',
    utensile:      null,
    utensileNotFound: false,
    dataRientro:   '',
    feedback:      '',
    feedbackOk:    true,

    async cercaUtensile() {
      if (!this.queryUtensile.trim()) { this.utensile = null; this.utensileNotFound = false; return; }
      try {
        const r = await fetch('{{ route("operatore.cerca") }}', {
          method: 'POST',
          headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
          body: JSON.stringify({ q: this.queryUtensile })
        });
        const data = await r.json();
        if (data.articolo) {
          this.selezionaUtensile(data.articolo);
          this.utensileNotFound = false;
        } else {
          this.utensile = null;
          this.utensileNotFound = true;
        }
      } catch(e) { this.showFeedback('Errore', false); }
    },

    selezionaUtensile(art) {
      this.utensile = art;
      this.queryUtensile = art.codice;
      this.utensileNotFound = false;
    },

    async preleva() {
      if (!this.utensile) return;
      try {
        const r = await fetch('{{ route("operatore.prestiti.store") }}', {
          method: 'POST',
          headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
          body: JSON.stringify({ id_articolo: this.utensile.id, data_rientro_prevista: this.dataRientro || null })
        });
        const data = await r.json();
        if (data.success) {
          this.showFeedback(data.message, true);
          this.utensile = null;
          this.queryUtensile = '';
          setTimeout(() => location.reload(), 1500);
        } else {
          this.showFeedback(data.message, false);
        }
      } catch(e) { this.showFeedback('Errore', false); }
    },

    async rientro(id) {
      try {
        const r = await fetch(`/operatore/prestiti/${id}/rientro`, {
          method: 'PATCH',
          headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}
        });
        const data = await r.json();
        if (data.success) {
          document.getElementById('prestito-' + id)?.remove();
          this.showFeedback(data.message, true);
        } else {
          this.showFeedback(data.message, false);
        }
      } catch(e) { this.showFeedback('Errore', false); }
    },

    showFeedback(msg, ok = true) {
      this.feedback   = msg;
      this.feedbackOk = ok;
      setTimeout(() => { this.feedback = ''; }, 3500);
    }
  }
}
</script>
@endpush
