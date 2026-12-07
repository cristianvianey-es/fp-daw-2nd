{{-- resources/views/libros/show.blade.php --}}
@extends('layout')
@section('titulo', $libro->titulo)
@section('contenido')
  <h1>{{ $libro->titulo }}</h1>
  <p>{{ $libro->autor }} ({{ $libro->anio }}) - {{ $libro->precio }} €</p>
@endsection
