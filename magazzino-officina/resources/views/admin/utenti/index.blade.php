@extends('layouts.ufficio')

@section('title', 'Gestione Utenti')
@section('page-icon', '👥')
@section('page-title', 'Gestione utenti')

@section('content')
<div x-data="gestioneUtenti()">

{{-- Form nuovo utente --}}
<div class="card" style="margin-bottom:20px;">
  <div class="card-header">
    <span class="card-title">➕ Nuovo utente</span>
    <button type="button" @click="showForm = !showForm" class="btn btn-ghost btn-sm">
      <span x-text="showForm ? '▲ Chiudi' : '▼ Espandi'"></span>
    </button>
  </div>
  <div x-show="showForm" x-cloak class="card-body">
    <form method="POST" action="{{ route('admin.utenti.store') }}">
      @csrf
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Nome *</label>
          <input type="text" name="name" class="form-control" required placeholder="Nome completo"
                 value="{{ old('name') }}">
          @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
          <label class="form-label">Email *</label>
          <input type="email" name="email" class="form-control" required placeholder="email@example.com"
                 value="{{ old('email') }}">
          @error('email') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
          <label class="form-label">Password *</label>
          <input type="password" name="password" class="form-control" required placeholder="Min. 8 caratteri">
          @error('password') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
          <label class="form-label">Ruolo *</label>
          <select name="ruolo" class="form-control" required>
            <option value="operatore" {{ old('ruolo')=='operatore'?'selected':'' }}>Operatore</option>
            <option value="ufficio"   {{ old('ruolo')=='ufficio'  ?'selected':'' }}>Ufficio</option>
            <option value="admin"     {{ old('ruolo')=='admin'    ?'selected':'' }}>Admin</option>
          </select>
          @error('ruolo') <div class="form-error">{{ $message }}</div> @enderror
        </div>
      </div>
      <div style="margin-top:14px;">
        <button type="submit" class="btn btn-primary">Crea utente</button>
      </div>
    </form>
  </div>
</div>

{{-- Tabella utenti --}}
<div class="table-wrap">
  <table class="mecna-table">
    <thead>
      <tr>
        <th>Nome</th>
        <th>Email</th>
        <th>Ruolo</th>
        <th>Stato</th>
        <th>Ultimo accesso</th>
        <th>Azioni</th>
      </tr>
    </thead>
    <tbody>
      @foreach($utenti as $utente)
      <tr id="row-{{ $utente->id }}">
        <td style="font-weight:600;">{{ $utente->name }}</td>
        <td class="text-muted" style="font-size:0.85rem;">{{ $utente->email }}</td>
        <td>
          @php $ruoloCls = ['admin'=>'badge-accent','ufficio'=>'badge-blue','operatore'=>'badge-green'][$utente->ruolo] ?? 'badge-muted'; @endphp
          <span class="badge {{ $ruoloCls }}">{{ strtoupper($utente->ruolo) }}</span>
        </td>
        <td>
          @if($utente->attivo)
          <span class="badge badge-green">ATTIVO</span>
          @else
          <span class="badge badge-muted">DISATTIVO</span>
          @endif
        </td>
        <td class="text-muted" style="font-size:0.82rem;">
          {{ $utente->ultimo_accesso?->format('d/m/Y H:i') ?? 'Mai' }}
        </td>
        <td>
          <div style="display:flex;align-items:center;gap:6px;">
            @if($utente->id !== auth()->id())
            {{-- Cambia ruolo --}}
            <select class="form-control" style="width:110px;padding:4px 8px;font-size:0.8rem;"
                    @change="cambiaRuolo({{ $utente->id }}, $event.target.value)">
              <option value="operatore" {{ $utente->ruolo==='operatore'?'selected':'' }}>Operatore</option>
              <option value="ufficio"   {{ $utente->ruolo==='ufficio'  ?'selected':'' }}>Ufficio</option>
              <option value="admin"     {{ $utente->ruolo==='admin'    ?'selected':'' }}>Admin</option>
            </select>

            {{-- Toggle attivo --}}
            @if($utente->attivo)
            <button class="btn btn-danger btn-sm" @click="toggleAttivo({{ $utente->id }}, false)">
              Disabilita
            </button>
            @else
            <button class="btn btn-success btn-sm" @click="toggleAttivo({{ $utente->id }}, true)">
              Abilita
            </button>
            @endif

            @else
            <span class="text-muted" style="font-size:0.8rem;font-style:italic;">Tu stesso</span>
            @endif
          </div>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

{{-- Feedback --}}
<div x-show="feedback" x-cloak
     :class="feedbackOk ? 'flash success' : 'flash error'"
     style="position:fixed;top:16px;right:16px;z-index:9999;"
     x-text="feedback">
</div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
function gestioneUtenti() {
  return {
    showForm:   @if($errors->any()) true @else false @endif,
    feedback:   '',
    feedbackOk: true,

    async cambiaRuolo(id, ruolo) {
      await this.update(id, { ruolo });
    },

    async toggleAttivo(id, attivo) {
      await this.update(id, { attivo: attivo ? 1 : 0 });
      if (!attivo) {
        const row = document.getElementById('row-' + id);
        if (row) setTimeout(() => location.reload(), 1200);
      }
    },

    async update(id, data) {
      try {
        const form = new FormData();
        form.append('_method', 'PATCH');
        form.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        Object.entries(data).forEach(([k,v]) => form.append(k, v));

        const r = await fetch(`/admin/utenti/${id}`, { method: 'POST', body: form });
        const json = await r.json();
        if (json.success) this.showFeedback('Aggiornato', true);
        else this.showFeedback(json.message || 'Errore', false);
      } catch(e) {
        this.showFeedback('Errore di connessione', false);
      }
    },

    showFeedback(msg, ok = true) {
      this.feedback   = msg;
      this.feedbackOk = ok;
      setTimeout(() => this.feedback = '', 3000);
    }
  }
}
</script>
@endpush
