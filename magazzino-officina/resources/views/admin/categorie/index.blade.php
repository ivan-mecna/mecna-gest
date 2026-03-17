@extends('layouts.ufficio')

@section('title', 'Categorie')
@section('page-icon', '🏷️')
@section('page-title', 'Categorie articoli')

@section('content')
<div x-data="{ editId: null, editNome: '', editTipo: '', editColore: '#6b7280', editNote: '', editSoglia: true }">

{{-- Form nuova categoria --}}
<div class="card" style="margin-bottom:20px;">
  <div class="card-header"><span class="card-title">➕ Nuova categoria</span></div>
  <div class="card-body">
    <form method="POST" action="{{ route('admin.categorie.store') }}">
      @csrf
      <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
        <div class="form-group" style="flex:1;min-width:160px;">
          <label class="form-label">Nome *</label>
          <input type="text" name="nome" class="form-control" required
                 value="{{ old('nome') }}" placeholder="Nome categoria">
          @error('nome') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
          <label class="form-label">Tipo *</label>
          <select name="tipo" class="form-control">
            <option value="materiale"   {{ old('tipo')=='materiale'   ?'selected':'' }}>Materiale</option>
            <option value="utensile"    {{ old('tipo')=='utensile'    ?'selected':'' }}>Utensile</option>
            <option value="consumabile" {{ old('tipo')=='consumabile' ?'selected':'' }}>Consumabile</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Colore</label>
          <input type="color" name="colore" class="form-control" style="width:60px;height:38px;padding:2px;"
                 value="{{ old('colore','#6b7280') }}">
        </div>
        <div class="form-group">
          <label class="form-label">Qtà minima</label>
          <label style="display:flex;align-items:center;gap:8px;height:38px;cursor:pointer;">
            <input type="hidden" name="soglia_attiva" value="0">
            <input type="checkbox" name="soglia_attiva" value="1"
                   {{ old('soglia_attiva', '1') == '1' ? 'checked' : '' }}
                   style="width:18px;height:18px;accent-color:var(--accent);">
            <span style="font-size:0.85rem;color:var(--text-muted);">Attiva</span>
          </label>
        </div>
        <div class="form-group" style="flex:2;min-width:200px;">
          <label class="form-label">Note</label>
          <input type="text" name="note" class="form-control" value="{{ old('note') }}" placeholder="Note opzionali">
        </div>
        <button type="submit" class="btn btn-primary" style="align-self:flex-end;">Crea</button>
      </div>
    </form>
  </div>
</div>

{{-- Tabella categorie --}}
<div class="table-wrap">
  <table class="mecna-table">
    <thead>
      <tr>
        <th>Nome</th>
        <th>Tipo</th>
        <th style="text-align:center">Qtà minima</th>
        <th style="text-align:center">Articoli</th>
        <th>Note</th>
        <th>Azioni</th>
      </tr>
    </thead>
    <tbody>
      @forelse($categorie as $cat)
      <tr>
        <td>
          <div style="display:flex;align-items:center;gap:8px;">
            <div style="width:12px;height:12px;border-radius:50%;background:{{ $cat->colore }};flex-shrink:0;"></div>
            <span style="font-weight:600;">{{ $cat->nome }}</span>
          </div>
        </td>
        <td><span class="badge badge-muted">{{ strtoupper($cat->tipo) }}</span></td>
        <td style="text-align:center;">
          @if($cat->soglia_attiva)
            <span class="badge" style="background:var(--accent-dim);color:var(--accent);">Sì</span>
          @else
            <span class="badge badge-muted">No</span>
          @endif
        </td>
        <td style="text-align:center;font-family:var(--font-mono);">{{ $cat->articoli_count }}</td>
        <td class="text-muted" style="font-size:0.85rem;">{{ $cat->note ?? '—' }}</td>
        <td>
          <div style="display:flex;gap:6px;">
            {{-- Edit inline --}}
            <button class="btn btn-ghost btn-sm"
                    @click="editId={{ $cat->id }}; editNome='{{ addslashes($cat->nome) }}'; editTipo='{{ $cat->tipo }}'; editColore='{{ $cat->colore }}'; editNote='{{ addslashes($cat->note ?? '') }}'; editSoglia={{ $cat->soglia_attiva ? 'true' : 'false' }}">
              Modifica
            </button>

            @if($cat->articoli_count == 0)
            <form method="POST" action="{{ route('admin.categorie.destroy', $cat) }}" onsubmit="return confirm('Eliminare questa categoria?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">Elimina</button>
            </form>
            @endif
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-muted);">Nessuna categoria</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- Modal edit --}}
<div x-show="editId" x-cloak
     style="position:fixed;inset:0;background:rgba(0,0,0,0.7);display:flex;align-items:center;justify-content:center;z-index:1000;">
  <div class="card" style="min-width:420px;max-width:95vw;" @click.stop>
    <div class="card-header">
      <span class="card-title">Modifica categoria</span>
      <button @click="editId=null" style="background:none;border:none;cursor:pointer;color:var(--text-muted);font-size:1.2rem;">✕</button>
    </div>
    <div class="card-body">
      <template x-if="editId">
        <form method="POST" :action="`/admin/categorie/${editId}`">
          @csrf @method('PUT')
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">Nome</label>
              <input type="text" name="nome" x-model="editNome" class="form-control" required>
            </div>
            <div class="form-group">
              <label class="form-label">Tipo</label>
              <select name="tipo" x-model="editTipo" class="form-control">
                <option value="materiale">Materiale</option>
                <option value="utensile">Utensile</option>
                <option value="consumabile">Consumabile</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Colore</label>
              <input type="color" name="colore" x-model="editColore" class="form-control" style="width:60px;height:38px;">
            </div>
            <div class="form-group">
              <label class="form-label">Qtà minima</label>
              <label style="display:flex;align-items:center;gap:8px;height:38px;cursor:pointer;">
                <input type="hidden" name="soglia_attiva" value="0">
                <input type="checkbox" name="soglia_attiva" value="1"
                       :checked="editSoglia"
                       @change="editSoglia = $event.target.checked"
                       style="width:18px;height:18px;accent-color:var(--accent);">
                <span style="font-size:0.85rem;color:var(--text-muted);">Attiva</span>
              </label>
            </div>
            <div class="form-group" style="grid-column:1/-1;">
              <label class="form-label">Note</label>
              <input type="text" name="note" x-model="editNote" class="form-control">
            </div>
          </div>
          <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:14px;">
            <button type="button" @click="editId=null" class="btn btn-ghost">Annulla</button>
            <button type="submit" class="btn btn-primary">Salva</button>
          </div>
        </form>
      </template>
    </div>
  </div>
</div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endpush
