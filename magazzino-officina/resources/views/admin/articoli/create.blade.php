@extends('layouts.ufficio')
@section('title', 'Nuovo articolo')
@section('page-icon', '➕')
@section('page-title', 'Nuovo articolo')
@section('page-actions')
  <a href="{{ route('admin.articoli.index') }}" class="btn btn-ghost btn-sm">← Articoli</a>
@endsection
@section('content')
<div style="max-width:700px;">
  <div class="card">
    <div class="card-body">
      <form method="POST" action="{{ route('admin.articoli.store') }}">
        @csrf
        @include('admin.articoli._form')
        <div style="margin-top:20px;display:flex;gap:10px;justify-content:flex-end;">
          <a href="{{ route('admin.articoli.index') }}" class="btn btn-ghost">Annulla</a>
          <button type="submit" class="btn btn-primary">Crea articolo</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
