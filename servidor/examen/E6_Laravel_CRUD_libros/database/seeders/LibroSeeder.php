<?php // database/seeders/LibroSeeder.php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Libro;

class LibroSeeder extends Seeder {
    public function run(): void {
        Libro::create(['titulo' => 'El Quijote', 'autor' => 'Cervantes', 'anio' => 1605, 'precio' => 12.50]);
        Libro::create(['titulo' => 'La Regenta', 'autor' => 'Clarín', 'anio' => 1884, 'precio' => 18.00]);
        $l = new Libro();                         // new + save (no necesita $fillable)
        $l->titulo = 'Niebla'; $l->autor = 'Unamuno'; $l->anio = 1914; $l->precio = 9.95;
        $l->save();
        $this->command->info('Libros insertados');
    }
}
