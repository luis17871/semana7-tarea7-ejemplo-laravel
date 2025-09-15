@extends('layouts.app')
@section('content')
<div class="container">
  <h1>Editar Post</h1>
  <form method="POST" action="{{ route('posts.update', $post) }}">
    @csrf @method('PUT')
    <label>Título</label>
    <input name="title" value="{{ old('title', $post->title) }}">
    @error('title') <div>{{ $message }}</div> @enderror

    <label>Contenido</label>
    <textarea name="body">{{ old('body', $post->body) }}</textarea>

    <button type="submit">Actualizar</button>
    <a href="{{ route('posts.index') }}">Volver</a>
  </form>
</div>
@endsection
