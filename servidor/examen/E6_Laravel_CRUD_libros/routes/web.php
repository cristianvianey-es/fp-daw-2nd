<?php // routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibroController;

Route::get('/', fn () => redirect()->route('libros.index'));
Route::get('/libros', [LibroController::class, 'index'])->name('libros.index');
Route::get('/libros/baratos', [LibroController::class, 'baratos'])->name('libros.baratos');
Route::get('/libros/crear', [LibroController::class, 'create'])->name('libros.create');   // ANTES de {libro}
Route::post('/libros', [LibroController::class, 'store'])->name('libros.store');
Route::get('/libros/{libro}', [LibroController::class, 'show'])->name('libros.show');
Route::post('/libros/{libro}/borrar', [LibroController::class, 'destroy'])->name('libros.destroy');
