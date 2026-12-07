<?php // database/migrations/xxxx_create_libros_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {                  // crea la tabla
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('autor');
            $table->integer('anio');
            $table->decimal('precio', 6, 2);
            $table->timestamps();                 // created_at y updated_at
        });
    }
    public function down(): void { Schema::dropIfExists('libros'); }   // deshace
};
