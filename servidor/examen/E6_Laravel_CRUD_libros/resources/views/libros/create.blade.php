{{-- resources/views/libros/create.blade.php --}}
@extends('layout')
@section('titulo', 'Nuevo libro')
@section('contenido')
  <form method="POST" action="{{ route('libros.store') }}">
    @csrf
    <p>Título <input name="titulo" ></p>
    <p>Autor <input name="autor" ></p>
    <p>Año <input type="number" name="anio" ></p>
    <p>Precio <input type="number" step="0.01" name="precio" ></p>
    <button>Guardar</button>
  </form>
@endsection
