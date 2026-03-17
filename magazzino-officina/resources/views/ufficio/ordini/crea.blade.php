@extends('layouts.ufficio')

@section('title', 'Nuovo ordine')
@section('page-icon', '➕')
@section('page-title', 'Crea ordine acquisto')

@section('page-actions')
  <a href="{{ route('ufficio.ordini.index') }}" class="btn btn-ghost btn-sm">← Ordini</a>
@endsection

@section('content')
<div x-data="creaOrdine()" style="max-width:900px;">

<form @submit.prevent="salva">
  @csrf

  {{-- Sezione 1: Info generali --}}
  <div class="card" style="margin-bottom:20px;">
    <div class="card-header"><span class="card-title">1 — Informazioni ordine</span></div>
    <div class="card-body">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Fornitore *</label>
          <input type="text" x-model="form.fornitore" class="form-control" required
                 placeholder="Nome fornitore">
        </div>
        <div class="form-group">
          <label class="form-label">Data prevista consegna</label>
          <input type="date" x-model="form.data_prevista" class="form-control"
                 :min="new Date().toISOString().split('T')[0]">
        </div>
        <div class="form-group" style="grid-column:1/-1;">
          <label class="form-label">Note</label>
          <textarea x-model="form.note" class="form-control" rows="2"
                    placeholder="Note interne..."></textarea>
        </div>
      </div>
    </div>
  </div>

  {{-- Sezione 2: Articoli sotto soglia --}}
  @if($sottoSoglia->isNotEmpty())
  <div class="card" style="margin-bottom:20px;">
    <div class="card-header">
      <span class="card-title">2 — Articoli sotto soglia ({{ $sottoSoglia->count() }})</span>
      <button type="button" class="btn btn-secondary btn-sm" @click="aggiungiSottoSoglia">
        ➕ Aggiungi selezionati
      </button>
    </div>
    <div class="card-body" style="padding:0;">
      <table class="mecna-table">
        <thead>
          <tr>
            <th style="width:40px;"><input type="checkbox" @change="selezionaTutti($event)" id="sel-tutti"></th>
            <th>Codice</th>
            <th>Descrizione</th>
            <th style="text-align:right">Giacenza</th>
            <th style="text-align:right">Minima</th>
            <th style="text-align:right">Ottimale</th>
            <th style="text-align:right">Da ordinare</th>
          </tr>
        </thead>
        <tbody>
          @foreach($sottoSoglia as $art)
          <tr>
            <td>
              <input type="checkbox"
                     :checked="sottoSogliaSelezionati[{{ $art->id }}]"
                     @change="toggleSottosoglia($event, {{ $art->id }}, '{{ $art->codice }}', '{{ addslashes($art->descrizione) }}', {{ $art->da_ordinare }})"
                     class="sottosoglia-cb" data-id="{{ $art->id }}">
            </td>
            <td class="mono text-accent">{{ $art->codice }}</td>
            <td>{{ $art->descrizione }}</td>
            <td style="text-align:right;color:var(--red);font-family:var(--font-mono);">
              {{ number_format($art->giacenza, 0) }}
            </td>
            <td style="text-align:right;font-family:var(--font-mono);">{{ number_format($art->scorta_minima, 0) }}</td>
            <td style="text-align:right;font-family:var(--font-mono);">{{ number_format($art->scorta_ottimale, 0) }}</td>
            <td style="text-align:right;">
              <input type="number"
                     x-model="sottoSogliaQta[{{ $art->id }}]"
                     class="form-control mono"
                     style="width:90px;text-align:right;display:inline-block;"
                     min="1" value="{{ max(1, $art->da_ordinare) }}"
                     @click.stop>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  @endif

  {{-- Sezione 3: Righe ordine --}}
  <div class="card" style="margin-bottom:20px;">
    <div class="card-header">
      <span class="card-title">3 — Righe ordine (<span x-text="righe.length"></span>)</span>
    </div>
    <div class="card-body">

      {{-- Autocomplete aggiunta manuale --}}
      <div style="display:flex;gap:10px;margin-bottom:14px;">
        <div style="flex:1;position:relative;">
          <input type="text" x-model="cercaArticolo" class="form-control"
                 placeholder="Cerca articolo per codice o descrizione..."
                 @input.debounce.300ms="ricercaArticoli"
                 @focus="showSuggestions = true"
                 autocomplete="off">
          <div x-show="showSuggestions && suggerimenti.length > 0" x-cloak
               style="position:absolute;top:100%;left:0;right:0;background:var(--surface2);border:1.5px solid var(--border);border-radius:var(--radius);z-index:100;max-height:200px;overflow-y:auto;">
            <template x-for="s in suggerimenti" :key="s.id">
              <div style="padding:8px 12px;cursor:pointer;border-bottom:1px solid var(--border-soft);"
                   @click="selezionaArticolo(s)"
                   @mouseenter="$el.style.background='var(--surface3)'"
                   @mouseleave="$el.style.background=''">
                <span class="mono text-accent" x-text="s.codice" style="font-size:0.8rem;"></span>
                <span x-text="' — ' + s.descrizione" style="font-size:0.875rem;"></span>
              </div>
            </template>
          </div>
        </div>
      </div>

      {{-- Lista righe --}}
      <div x-show="righe.length === 0" style="text-align:center;padding:20px;color:var(--text-muted);">
        Nessuna riga. Aggiungi articoli dalla sezione sopra o cerca manualmente.
      </div>

      <template x-for="(riga, idx) in righe" :key="riga.id_articolo">
        <div style="display:flex;align-items:center;gap:10px;padding:10px;background:var(--surface2);border-radius:var(--radius);margin-bottom:6px;">
          <div style="flex:1;">
            <span class="mono text-accent" x-text="riga.codice" style="font-size:0.82rem;"></span>
            <span x-text="' — ' + riga.descrizione" style="font-size:0.875rem;color:var(--text);margin-left:6px;"></span>
          </div>
          <input type="number" x-model="riga.quantita_ordinata" min="0.001" step="1"
                 class="form-control mono" style="width:90px;text-align:right;"
                 placeholder="Qtà">
          <button type="button" @click="rimuoviRiga(idx)"
                  style="background:var(--red-dim);border:1px solid var(--red);color:var(--red);border-radius:var(--radius);padding:6px 10px;cursor:pointer;font-size:0.9rem;">✕</button>
        </div>
      </template>

      <div x-show="righe.length > 0" style="text-align:right;color:var(--text-muted);font-size:0.85rem;margin-top:8px;">
        Totale righe: <strong x-text="righe.length"></strong>
      </div>
    </div>
  </div>

  {{-- Pulsanti salvataggio --}}
  <div style="display:flex;gap:12px;justify-content:flex-end;">
    <button type="submit" @click="form.azione='bozza'" class="btn btn-secondary">
      💾 Salva come bozza
    </button>
    <button type="submit" @click="confermaInvia" class="btn btn-primary">
      📤 Salva e invia
    </button>
  </div>

</form>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
const ARTICOLI_JSON = @json($articoli->map(fn($a) => ['id'=>$a->id,'codice'=>$a->codice,'descrizione'=>$a->descrizione]));

function creaOrdine() {
  return {
    form: { fornitore: '', data_prevista: '', note: '', azione: 'bozza' },
    righe: [],
    cercaArticolo: '',
    suggerimenti: [],
    showSuggestions: false,
    sottoSogliaSelezionati: {},
    sottoSogliaQta: {},

    ricercaArticoli() {
      const q = this.cercaArticolo.toLowerCase().trim();
      if (!q) { this.suggerimenti = []; return; }
      this.suggerimenti = ARTICOLI_JSON.filter(a =>
        a.codice.toLowerCase().includes(q) || a.descrizione.toLowerCase().includes(q)
      ).slice(0, 8);
    },

    selezionaArticolo(art) {
      if (this.righe.find(r => r.id_articolo == art.id)) {
        this.showSuggestions = false; this.cercaArticolo = ''; return;
      }
      this.righe.push({ id_articolo: art.id, codice: art.codice, descrizione: art.descrizione, quantita_ordinata: 1 });
      this.cercaArticolo = '';
      this.suggerimenti = [];
      this.showSuggestions = false;
    },

    rimuoviRiga(idx) { this.righe.splice(idx, 1); },

    toggleSottosoglia(e, id, codice, desc, qtaSuggerita) {
      this.sottoSogliaSelezionati[id] = e.target.checked;
      if (!this.sottoSogliaQta[id]) this.sottoSogliaQta[id] = Math.ceil(qtaSuggerita) || 1;
    },

    selezionaTutti(e) {
      document.querySelectorAll('.sottosoglia-cb').forEach(cb => {
        cb.checked = e.target.checked;
        cb.dispatchEvent(new Event('change'));
      });
    },

    aggiungiSottoSoglia() {
      // @foreach($sottoSoglia as $art)
      const sotto = @json($sottoSoglia->map(fn($a)=>['id'=>$a->id,'codice'=>$a->codice,'descrizione'=>$a->descrizione]));
      Object.entries(this.sottoSogliaSelezionati).forEach(([id, sel]) => {
        if (!sel) return;
        const art = sotto.find(a => a.id == id);
        if (!art) return;
        if (this.righe.find(r => r.id_articolo == id)) return;
        this.righe.push({ id_articolo: parseInt(id), codice: art.codice, descrizione: art.descrizione, quantita_ordinata: parseInt(this.sottoSogliaQta[id]) || 1 });
      });
    },

    confermaInvia(e) {
      if (!confirm('Confermi invio ordine? Lo stato diventerà "Inviato".')) { e.preventDefault(); return; }
      this.form.azione = 'invia';
    },

    async salva() {
      if (!this.form.fornitore) { alert('Fornitore obbligatorio'); return; }
      if (this.righe.length === 0) { alert('Aggiungi almeno una riga'); return; }

      const payload = {
        fornitore:     this.form.fornitore,
        data_prevista: this.form.data_prevista || null,
        note:          this.form.note || null,
        azione:        this.form.azione,
        righe:         this.righe.map(r => ({ id_articolo: r.id_articolo, quantita_ordinata: parseFloat(r.quantita_ordinata) }))
      };

      try {
        const r = await fetch('{{ route("ufficio.ordini.store") }}', {
          method: 'POST',
          headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
          body: JSON.stringify(payload)
        });
        if (r.redirected) { window.location = r.url; return; }
        const data = await r.json();
        if (data.redirect) window.location = data.redirect;
        else alert('Errore: ' + (data.message || 'Risposta non valida'));
      } catch(e) {
        // fallback: form tradizionale
        const f = document.createElement('form');
        f.method = 'POST'; f.action = '{{ route("ufficio.ordini.store") }}';
        const csrf = document.createElement('input');
        csrf.type='hidden'; csrf.name='_token'; csrf.value='{{ csrf_token() }}'; f.appendChild(csrf);
        // aggiunge tutti i campi
        const addField = (name, value) => { const i = document.createElement('input'); i.type='hidden'; i.name=name; i.value=value; f.appendChild(i); };
        addField('fornitore', this.form.fornitore);
        addField('data_prevista', this.form.data_prevista||'');
        addField('note', this.form.note||'');
        addField('azione', this.form.azione);
        this.righe.forEach((riga, idx) => {
          addField(`righe[${idx}][id_articolo]`, riga.id_articolo);
          addField(`righe[${idx}][quantita_ordinata]`, riga.quantita_ordinata);
        });
        document.body.appendChild(f); f.submit();
      }
    }
  }
}
</script>
@endpush
