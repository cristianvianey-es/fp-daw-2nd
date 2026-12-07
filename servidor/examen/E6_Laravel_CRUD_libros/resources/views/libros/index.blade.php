{{-- resources/views/libros/index.blade.php --}}
@extends('layout')
@section('titulo', 'Listado')
@section('contenido')
  <table border="1">
    <tr><th>Título</th><th>Autor</th><th>Precio</th><th></th></tr>
    @forelse ($libros as $l)
      <tr>
        <td><a href="{{ route('libros.show', $l) }}">{{ $l->titulo }}</a></td>
        <td>{{ $l->autor }}</td><td>{{ $l->precio }} €</td>
        <td>
          <form method="POST" action="{{ route('libros.destroy', $l) }}">
            @csrf
            <button>Borrar</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="4">No hay libros.</td></tr>
    @endforelse
  </table>
@endsection
