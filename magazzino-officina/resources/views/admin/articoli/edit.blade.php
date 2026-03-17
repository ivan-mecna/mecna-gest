@extends('layouts.ufficio')
@section('title', 'Modifica '.$articolo->codice)
@section('page-icon', '✏️')
@section('page-title', 'Modifica articolo')
@section('page-actions')
  <a href="{{ route('admin.articoli.index') }}" class="btn btn-ghost btn-sm">← Articoli</a>
@endsection
@section('content')
<div style="max-width:700px;">
  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('admin.articoli.update', $articolo) }}">
        @csrf @method('PUT')
        @include('admin.articoli._form')
        <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
          <a href="{{ route('admin.articoli.index') }}" class="btn btn-ghost">Annulla</a>
          <button type="submit" class="btn btn-primary">Salva modifiche</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
