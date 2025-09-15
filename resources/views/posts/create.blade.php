@extends('layouts.app')
@section('content')
<div class="container">
  <h1>Nuevo Post</h1>
  <form method="POST" action="{{ route('posts.store') }}">
    @csrf
    <label>Título</label>
    <input name="title" value="{{ old('title') }}">
    @error('title') <div>{{ $message }}</div> @enderror

    <label>Contenido</label>
    <textarea name="body">{{ old('body') }}</textarea>

    <button type="submit">Guardar</button>
    <a href="{{ route('posts.index') }}">Volver</a>
  </form>
</div>
@endsection
