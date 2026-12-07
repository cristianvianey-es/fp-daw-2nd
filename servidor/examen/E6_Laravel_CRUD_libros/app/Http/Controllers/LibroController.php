<?php // app/Http/Controllers/LibroController.php
namespace App\Http\Controllers;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller {
    public function index() {
        $libros = Libro::orderBy('titulo')->get();
        return view('libros.index', compact('libros'));
    }
    public function baratos() {
        $libros = Libro::baratos()->orderBy('precio')->get();
        return view('libros.index', compact('libros'));
    }
    public function show(Libro $libro) {          // Route Model Binding: 404 si no existe
        return view('libros.show', compact('libro'));
    }
    public function create() { return view('libros.create'); }
    public function store(Request $request) {
        $datos = $request->validate([             // si falla, vuelve al formulario
            'titulo' => 'required|max:255',
            'autor'  => 'required|max:255',
            'anio'   => 'required|integer|min:1000|max:' . date('Y'),
            'precio' => 'required|numeric|min:0',
        ]);
        Libro::create($datos);
        return redirect()->route('libros.index');
    }
    public function destroy(Libro $libro) {
        $libro->delete();
        return redirect()->route('libros.index');
    }
}
