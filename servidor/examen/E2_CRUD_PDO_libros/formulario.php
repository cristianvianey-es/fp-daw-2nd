<?php
// formulario.php: alta (sin id) y modificación (con ?id=)
require_once 'conexion.php';
$errores = [];
$libro = ['id' => '', 'titulo' => '', 'autor' => '', 'anio' => '', 'precio' => ''];

// Editar: cargar los datos actuales
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $st = $pdo->prepare('SELECT * FROM libros WHERE id = ?');
    $st->execute([(int)$_GET['id']]);
    $fila = $st->fetch();                      // false si no existe
    if (!$fila) { die('Libro no encontrado. <a href="index.php">Volver</a>'); }
    $libro = $fila;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['id', 'titulo', 'autor', 'anio', 'precio'] as $c) { $libro[$c] = trim($_POST[$c] ?? ''); }
    if ($libro['titulo'] === '') $errores[] = 'El título es obligatorio.';
    if ($libro['autor'] === '')  $errores[] = 'El autor es obligatorio.';
    $anio = filter_var($libro['anio'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1000, 'max_range' => (int)date('Y')]]);
    if ($anio === false) $errores[] = 'Año no válido.';
    $precio = filter_var(str_replace(',', '.', $libro['precio']), FILTER_VALIDATE_FLOAT);
    if ($precio === false || $precio < 0) $errores[] = 'Precio no válido.';

    if (!$errores) {
        try {
            $datos = [':t' => $libro['titulo'], ':a' => $libro['autor'], ':y' => $anio, ':p' => $precio];
            if ($libro['id'] === '') {           // INSERT
                $st = $pdo->prepare('INSERT INTO libros (titulo, autor, anio, precio) VALUES (:t, :a, :y, :p)');
            } else {                             // UPDATE
                $datos[':id'] = (int)$libro['id'];
                $st = $pdo->prepare('UPDATE libros SET titulo = :t, autor = :a, anio = :y, precio = :p WHERE id = :id');
            }
            $st->execute($datos);
            header('Location: index.php?ok=1');   // PRG: evita reenviar al recargar
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errores[] = 'Error al guardar.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><title>Libro</title></head>
<body>
<h1><?= $libro['id'] === '' ? 'Nuevo libro' : 'Editar libro' ?></h1>
<?php foreach ($errores as $err): ?><p style="color:red"><?= e($err) ?></p><?php endforeach; ?>
<form method="post">
  <input type="hidden" name="id" value="<?= e($libro['id']) ?>">
  <p>Título <input name="titulo" value="<?= e($libro['titulo']) ?>" required></p>
  <p>Autor <input name="autor" value="<?= e($libro['autor']) ?>" required></p>
  <p>Año <input type="number" name="anio" value="<?= e($libro['anio']) ?>" required></p>
  <p>Precio <input type="number" step="0.01" min="0" name="precio" value="<?= e($libro['precio']) ?>" required></p>
  <button>Guardar</button> <a href="index.php">Cancelar</a>
</form>
</body></html>
