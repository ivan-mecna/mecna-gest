@extends('layouts.officina')

@section('title', 'Magazzino')
@section('screen-title', 'SCANNER MAGAZZINO')

@section('content')
<div x-data="scanner()" style="max-width:600px;margin:0 auto;">

  <!-- Input scanner / ricerca -->
  <div>
    <label style="font-size:0.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.1em;font-weight:600;display:block;margin-bottom:6px;">
      Codice barcode o descrizione
    </label>
    <input
      type="text"
      class="scanner-input"
      placeholder="Scansiona o digita codice..."
      x-model="query"
      x-ref="input"
      @keyup.enter="cerca"
      @input.debounce.600ms="cerca"
      autocomplete="off"
      autocorrect="off"
      autocapitalize="off"
      spellcheck="false"
    >
  </div>

  <!-- Risultato articolo -->
  <div x-show="articolo" x-cloak class="articolo-card" x-transition>
    <div class="art-code" x-text="articolo?.codice"></div>
    <div class="art-desc" x-text="articolo?.descrizione"></div>

    <div style="display:flex;align-items:baseline;gap:8px;margin:12px 0;">
      <span class="art-giacenza" :class="articolo?.stato"
            x-text="articolo?.giacenza + ' ' + (articolo?.unita_misura ?? '')"></span>
      <span style="font-size:0.8rem;color:var(--text-muted)">giacenza attuale</span>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;font-size:0.8rem;color:var(--text-muted);margin-bottom:14px;">
      <span>Min: <strong x-text="articolo?.scorta_minima"></strong></span>
      <span>Ottimale: <strong x-text="articolo?.scorta_ottimale"></strong></span>
      <span x-show="articolo?.posizione">Pos: <strong x-text="articolo?.posizione"></strong></span>
      <span x-show="articolo?.categoria">Cat: <strong x-text="articolo?.categoria"></strong></span>
    </div>

    <!-- Quantità e bottoni -->
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
      <input
        type="number"
        x-model="quantita"
        min="0.001"
        step="1"
        class="form-control"
        style="font-size:1.2rem;font-family:var(--font-mono);text-align:center;max-width:120px;"
        placeholder="Qtà"
      >
      <span style="font-size:0.9rem;color:var(--text-muted)" x-text="articolo?.unita_misura"></span>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
      <button class="touch-btn touch-btn-carico" @click="movimento('carico')">
        ↑ CARICO
      </button>
      <button class="touch-btn touch-btn-scarico" @click="movimento('scarico')">
        ↓ SCARICO
      </button>
    </div>

    <!-- Causale opzionale -->
    <div style="margin-top:10px;">
      <input
        type="text"
        x-model="causale"
        class="form-control"
        placeholder="Causale (opzionale)"
        style="font-size:0.9rem;"
      >
    </div>
  </div>

  <!-- Messaggio non trovato -->
  <div x-show="notFound" x-cloak x-transition
       style="margin-top:20px;padding:20px;background:var(--surface2);border:1.5px solid var(--border);border-radius:var(--radius-lg);text-align:center;color:var(--text-muted);">
    <div style="font-size:2rem;margin-bottom:8px;">🔍</div>
    <div>Articolo non trovato</div>
    <div style="font-size:0.8rem;margin-top:4px;" x-text="'Ricerca: ' + query"></div>
  </div>

  <!-- Feedback operazione -->
  <div x-show="feedback" x-cloak x-transition
       :class="feedbackTipo === 'success' ? 'flash success' : 'flash error'"
       style="position:fixed;top:16px;left:50%;transform:translateX(-50%);max-width:90%;z-index:999;"
       x-text="feedback">
  </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
function scanner() {
  return {
    query:       '',
    articolo:    null,
    quantita:    1,
    causale:     '',
    notFound:    false,
    feedback:    '',
    feedbackTipo:'success',

    async cerca() {
      if (!this.query.trim()) { this.articolo = null; this.notFound = false; return; }

      try {
        const r = await fetch('{{ route("operatore.cerca") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify({ q: this.query })
        });
        const data = await r.json();
        if (data.articolo) {
          this.articolo = data.articolo;
          this.notFound = false;
          this.quantita = 1;
          this.causale  = '';
        } else {
          this.articolo = null;
          this.notFound = true;
        }
      } catch(e) {
        this.showFeedback('Errore di connessione', 'error');
      }
    },

    async movimento(tipo) {
      if (!this.articolo || !this.quantita) return;

      try {
        const r = await fetch('{{ route("operatore.movimento") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify({
            id_articolo: this.articolo.id,
            tipo:        tipo,
            quantita:    this.quantita,
            causale:     this.causale
          })
        });
        const data = await r.json();

        if (data.success) {
          this.articolo.giacenza = data.nuova_giacenza;
          this.articolo.stato    = data.stato;
          this.showFeedback(data.message, 'success');
          this.quantita = 1;
          this.causale  = '';
          // rimetti il focus sull'input
          this.$nextTick(() => this.$refs.input.focus());
        } else {
          this.showFeedback(data.message || 'Errore', 'error');
        }
      } catch(e) {
        this.showFeedback('Errore di connessione', 'error');
      }
    },

    showFeedback(msg, tipo = 'success') {
      this.feedback     = msg;
      this.feedbackTipo = tipo;
      setTimeout(() => { this.feedback = ''; }, 3500);
    }
  }
}
</script>
@endpush
