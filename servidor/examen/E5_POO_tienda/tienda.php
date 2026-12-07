<?php
// tienda.php
declare(strict_types=1);

interface Descontable {                          // contrato: solo firmas públicas
    public function aplicarDescuento(float $porcentaje): void;
}

trait Etiquetable {                              // código reutilizable (use)
    public function etiqueta(): string {
        return '[' . static::class . '] ' . $this->getNombre();   // static::class = clase real
    }
}

abstract class Producto {                        // no se puede instanciar
    public const IVA = 0.21;
    private static int $contador = 0;            // compartido por todas las instancias

    public function __construct(
        public readonly string $codigo,          // readonly (8.1): se asigna una sola vez
        private string $nombre,
        protected float $precio                  // protected: las hijas lo pueden modificar
    ) {
        if ($precio <= 0) {
            throw new InvalidArgumentException("Precio no válido para $nombre");
        }
        self::$contador++;
    }
    public function getNombre(): string { return $this->nombre; }
    public function precioConIva(): float {
        return round($this->precio * (1 + static::IVA), 2);   // static:: usa el IVA de la hija si lo redefine
    }
    public static function total(): int { return self::$contador; }
    abstract public function descripcion(): string;            // obligatorio en las hijas
    public function __toString(): string {
        return $this->descripcion() . ' - ' . number_format($this->precioConIva(), 2, ',', '.') . ' €';
    }
}

class Libro extends Producto implements Descontable {
    use Etiquetable;
    public const IVA = 0.04;                     // los libros tienen IVA superreducido
    public function __construct(string $codigo, string $nombre, float $precio, private string $autor) {
        parent::__construct($codigo, $nombre, $precio);   // obligatorio si la hija tiene constructor
    }
    public function descripcion(): string { return "Libro: {$this->getNombre()} de {$this->autor}"; }
    public function aplicarDescuento(float $porcentaje): void {
        if ($porcentaje < 0 || $porcentaje > 50) {
            throw new InvalidArgumentException('Descuento entre 0 y 50 %');
        }
        $this->precio *= (1 - $porcentaje / 100);
    }
}

final class Electronico extends Producto {       // final: nadie puede heredar de ella
    use Etiquetable;
    public function __construct(string $codigo, string $nombre, float $precio, private int $garantia = 24) {
        parent::__construct($codigo, $nombre, $precio);
    }
    public function descripcion(): string { return "Electrónico: {$this->getNombre()} ({$this->garantia} meses)"; }
}

class Carrito {
    private array $productos = [];
    public function agregar(Producto $p): void { $this->productos[] = $p; }   // admite cualquier hija
    public function total(): float {
        $t = 0.0;
        foreach ($this->productos as $p) { $t += $p->precioConIva(); }       // polimorfismo
        return round($t, 2);
    }
    public function listar(): void { foreach ($this->productos as $p) { echo $p, PHP_EOL; } }
}

// ---- Programa principal ----
$carrito = new Carrito();
$libro = new Libro('L1', 'El Quijote', 20.0, 'Cervantes');
$raton = new Electronico('E1', 'Ratón', 15.0);
try {
    $libro->aplicarDescuento(10);                // 20 -> 18
    $carrito->agregar($libro);
    $carrito->agregar($raton);
    $carrito->agregar(new Electronico('E2', 'Cable', -3));   // lanza la excepción
} catch (InvalidArgumentException $ex) {
    echo 'Error: ', $ex->getMessage(), PHP_EOL;
}
$carrito->listar();                               // 18,72 € y 18,15 €
echo 'Total: ', $carrito->total(), ' €', PHP_EOL; // 36.87
echo $libro->etiqueta(), PHP_EOL;                 // [Libro] El Quijote
var_dump($libro instanceof Descontable, $raton instanceof Descontable, $raton instanceof Producto); // true false true
echo 'Productos creados: ', Producto::total(), PHP_EOL;   // 2
try {
    $libro->codigo = 'X';                         // no se puede modificar
} catch (Error $err) {
    echo $err->getMessage(), PHP_EOL;             // Cannot modify readonly property ...
}
