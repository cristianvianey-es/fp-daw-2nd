{{-- resources/views/layout.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>@yield('titulo') - Librería</title></head>
<body>
  <nav><a href="{{ route('libros.index') }}">Libros</a> | <a href="{{ route('libros.baratos') }}">Baratos</a> |
       <a href="{{ route('libros.create') }}">Nuevo</a></nav>
  @yield('contenido')
</body>
</html>
