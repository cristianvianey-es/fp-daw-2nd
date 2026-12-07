<?php // app/Models/Libro.php  (modelo Libro -> tabla libros)
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model {
    protected $fillable = ['titulo', 'autor', 'anio', 'precio'];   // asignación en masa
    protected $casts = ['precio' => 'decimal:2'];
    public function scopeBaratos($query) { return $query->where('precio', '<', 15); }  // Libro::baratos()
}
