<?php
// index.php: listar, buscar por autor, paginar y borrar
require_once 'conexion.php';
$mensaje = isset($_GET['ok']) ? 'Cambios guardados.' : '';

// BORRAR: por POST, nunca con un enlace GET
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'borrar') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id !== false) {
        $st = $pdo->prepare('DELETE FROM libros WHERE id = ?');
        $st->execute([$id]);
        $mensaje = $st->rowCount() ? 'Libro borrado.' : 'Ese libro no existe.';
    }
}

// BÚSQUEDA y PAGINACIÓN
$buscar    = trim($_GET['buscar'] ?? '');
$porPagina = 5;
$pagina    = filter_var($_GET['pag'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
$inicio    = ($pagina - 1) * $porPagina;

$st = $pdo->prepare('SELECT COUNT(*) FROM libros WHERE autor LIKE ?');
$st->execute(["%$buscar%"]);
$total   = (int)$st->fetchColumn();
$paginas = max(1, (int)ceil($total / $porPagina));

$st = $pdo->prepare('SELECT * FROM libros WHERE autor LIKE :b ORDER BY titulo LIMIT :ini, :n');
$st->bindValue(':b', "%$buscar%");
$st->bindValue(':ini', $inicio, PDO::PARAM_INT);   // LIMIT exige enteros
$st->bindValue(':n', $porPagina, PDO::PARAM_INT);
$st->execute();
$libros = $st->fetchAll();
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><title>Libros</title></head>
<body>
<h1>Libros</h1>
<p style="color:green"><?= e($mensaje) ?></p>
<form method="get">
  <input name="buscar" value="<?= e($buscar) ?>" placeholder="Autor">
  <button>Buscar</button> <a href="formulario.php">Nuevo libro</a>
</form>
<table border="1">
  <tr><th>Título</th><th>Autor</th><th>Año</th><th>Precio</th><th>Acciones</th></tr>
  <?php foreach ($libros as $l): ?>
  <tr>
    <td><?= e($l['titulo']) ?></td><td><?= e($l['autor']) ?></td><td><?= $l['anio'] ?></td>
    <td><?= number_format((float)$l['precio'], 2, ',', '.') ?> €</td>
    <td>
      <a href="formulario.php?id=<?= $l['id'] ?>">Editar</a>
      <form method="post" style="display:inline" onsubmit="return confirm('¿Borrar?')">
        <input type="hidden" name="id" value="<?= $l['id'] ?>">
        <button name="accion" value="borrar">Borrar</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<p>
<?php for ($p = 1; $p <= $paginas; $p++): ?>
  <?php if ($p === $pagina): ?><b><?= $p ?></b>
  <?php else: ?><a href="?pag=<?= $p ?>&buscar=<?= urlencode($buscar) ?>"><?= $p ?></a><?php endif; ?>
<?php endfor; ?>
(<?= $total ?> libros)</p>
</body></html>
