@extends('layouts.app')
@section('content')
<div class="container">
  <h1>Posts</h1>
  @if(session('ok')) <div>{{ session('ok') }}</div> @endif
  <a href="{{ route('posts.create') }}">Nuevo</a>
  <table border="1" cellpadding="6">
    <thead><tr><th>ID</th><th>Título</th><th>Acciones</th></tr></thead>
    <tbody>
    @foreach($posts as $p)
      <tr>
        <td>{{ $p->id }}</td>
        <td><a href="{{ route('posts.show', $p) }}">{{ $p->title }}</a></td>
        <td>
          <a href="{{ route('posts.edit', $p) }}">Editar</a>
          <form action="{{ route('posts.destroy', $p) }}" method="POST" style="display:inline">
            @csrf @method('DELETE')
            <button type="submit" onclick="return confirm('¿Eliminar?')">Eliminar</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  {{ $posts->links() }}
</div>
@endsection
