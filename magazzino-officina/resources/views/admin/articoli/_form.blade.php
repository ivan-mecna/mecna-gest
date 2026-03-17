<div class="form-grid">
  <div class="form-group">
    <label class="form-label">Codice *</label>
    <input type="text" name="codice" class="form-control mono" required
           value="{{ old('codice', $articolo->codice ?? '') }}" placeholder="es. VIT-M6-30">
    @error('codice') <div class="form-error">{{ $message }}</div> @enderror
  </div>
  <div class="form-group">
    <label class="form-label">Descrizione *</label>
    <input type="text" name="descrizione" class="form-control" required
           value="{{ old('descrizione', $articolo->descrizione ?? '') }}">
    @error('descrizione') <div class="form-error">{{ $message }}</div> @enderror
  </div>
  <div class="form-group">
    <label class="form-label">Categoria *</label>
    <select name="id_categoria" class="form-control" required>
      <option value="">Seleziona...</option>
      @foreach($categorie as $cat)
      <option value="{{ $cat->id }}"
        {{ old('id_categoria', $articolo->id_categoria ?? '') == $cat->id ? 'selected' : '' }}>
        {{ $cat->nome }} ({{ $cat->tipo }})
      </option>
      @endforeach
    </select>
    @error('id_categoria') <div class="form-error">{{ $message }}</div> @enderror
  </div>
  <div class="form-group">
    <label class="form-label">Posizione</label>
    <input type="text" name="posizione" class="form-control mono"
           value="{{ old('posizione', $articolo->posizione ?? '') }}" placeholder="es. A3-S2">
  </div>
  <div class="form-group">
    <label class="form-label">Scorta minima</label>
    <input type="number" name="scorta_minima" class="form-control" step="0.001" min="0"
           value="{{ old('scorta_minima', $articolo->scorta_minima ?? 0) }}">
  </div>
  <div class="form-group">
    <label class="form-label">Scorta ottimale</label>
    <input type="number" name="scorta_ottimale" class="form-control" step="0.001" min="0"
           value="{{ old('scorta_ottimale', $articolo->scorta_ottimale ?? 0) }}">
  </div>
  <div class="form-group">
    <label class="form-label">Unità di misura</label>
    <input type="text" name="unita_misura" class="form-control" maxlength="20"
           value="{{ old('unita_misura', $articolo->unita_misura ?? 'pz') }}" placeholder="pz, kg, ml, mt...">
  </div>
  <div class="form-group">
    <label class="form-label">Fornitore</label>
    <input type="text" name="fornitore" class="form-control"
           value="{{ old('fornitore', $articolo->fornitore ?? '') }}">
  </div>
  <div class="form-group">
    <label class="form-label">Codice fornitore</label>
    <input type="text" name="codice_fornitore" class="form-control mono"
           value="{{ old('codice_fornitore', $articolo->codice_fornitore ?? '') }}">
  </div>
  <div class="form-group">
    <label class="form-label">Prezzo unitario (€)</label>
    <input type="number" name="prezzo_unitario" class="form-control" step="0.0001" min="0"
           value="{{ old('prezzo_unitario', $articolo->prezzo_unitario ?? '') }}">
  </div>
  <div class="form-group" style="grid-column:1/-1;">
    <label class="form-label">Note</label>
    <textarea name="note" class="form-control" rows="2">{{ old('note', $articolo->note ?? '') }}</textarea>
  </div>
  <div class="form-group">
    <label class="form-label">Qtà minima</label>
    <label style="display:flex;align-items:center;gap:8px;height:38px;cursor:pointer;">
      <input type="hidden" name="soglia_attiva" value="0">
      <input type="checkbox" name="soglia_attiva" value="1"
             {{ old('soglia_attiva', ($articolo->soglia_attiva ?? true) ? '1' : '0') == '1' ? 'checked' : '' }}
             style="width:18px;height:18px;accent-color:var(--accent);">
      <span style="font-size:0.85rem;color:var(--text-muted);">Attiva soglia minima</span>
    </label>
  </div>
  @isset($articolo)
  <div class="form-group">
    <label class="form-label">Attivo</label>
    <select name="attivo" class="form-control">
      <option value="1" {{ old('attivo', $articolo->attivo ? '1':'0') == '1' ? 'selected':'' }}>Sì</option>
      <option value="0" {{ old('attivo', $articolo->attivo ? '1':'0') == '0' ? 'selected':'' }}>No</option>
    </select>
  </div>
  @endisset
</div>
