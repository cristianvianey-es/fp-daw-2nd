<?php
// preferencias.php: todo el PHP antes de la salida (setcookie envía cabeceras)
$idiomas = ['es' => 'Español', 'en' => 'English'];
$temas   = ['claro', 'oscuro'];
$textos  = ['es' => ['hola' => 'Hola', 'visitas' => 'Visitas', 'guardar' => 'Guardar', 'borrar' => 'Borrar preferencias'],
            'en' => ['hola' => 'Hello', 'visitas' => 'Visits', 'guardar' => 'Save', 'borrar' => 'Delete preferences']];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'guardar') {
        $idioma = $_POST['idioma'] ?? 'es';
        $tema   = $_POST['tema'] ?? 'claro';
        $nombre = trim($_POST['nombre'] ?? '');
        if (is_string($idioma) && array_key_exists($idioma, $idiomas) && in_array($tema, $temas, true)) {
            $opc = ['expires' => time() + 30 * 24 * 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax'];
            setcookie('idioma', $idioma, $opc);
            setcookie('tema', $tema, $opc);
            setcookie('nombre', substr($nombre, 0, 30), $opc);
        }
    } elseif ($accion === 'borrar') {
        foreach (['idioma', 'tema', 'nombre', 'visitas'] as $c) {
            setcookie($c, '', time() - 3600, '/');   // caducidad en el pasado = borrar
        }
    }
    // PRG: la cookie nueva solo aparece en $_COOKIE en la SIGUIENTE petición
    header('Location: preferencias.php');
    exit;
}

// Contador de visitas (se renueva en cada petición)
$visitas = (int)($_COOKIE['visitas'] ?? 0) + 1;
setcookie('visitas', (string)$visitas, time() + 365 * 24 * 3600, '/');

// Leer con valor por defecto y VALIDAR (el usuario puede editar sus cookies)
$idioma = $_COOKIE['idioma'] ?? 'es';
if (!is_string($idioma) || !array_key_exists($idioma, $idiomas)) $idioma = 'es';
$tema   = in_array($_COOKIE['tema'] ?? '', $temas, true) ? $_COOKIE['tema'] : 'claro';
$nombre = is_string($_COOKIE['nombre'] ?? null) ? $_COOKIE['nombre'] : '';
$t = $textos[$idioma];
?>
<!DOCTYPE html>
<html lang="<?= $idioma ?>"><head><meta charset="UTF-8"><title>Preferencias</title>
<style>body{<?= $tema === 'oscuro' ? 'background:#222;color:#eee' : 'background:#fff;color:#000' ?>}</style></head>
<body>
<h1><?= $t['hola'] ?> <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></h1>
<p><?= $t['visitas'] ?>: <?= $visitas ?></p>
<form method="post">
  <input name="nombre" value="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>" placeholder="Nombre">
  <select name="idioma">
    <?php foreach ($idiomas as $cod => $txt): ?>
      <option value="<?= $cod ?>" <?= $cod === $idioma ? 'selected' : '' ?>><?= $txt ?></option>
    <?php endforeach; ?>
  </select>
  <?php foreach ($temas as $tm): ?>
    <label><input type="radio" name="tema" value="<?= $tm ?>" <?= $tm === $tema ? 'checked' : '' ?>> <?= $tm ?></label>
  <?php endforeach; ?>
  <button name="accion" value="guardar"><?= $t['guardar'] ?></button>
  <button name="accion" value="borrar"><?= $t['borrar'] ?></button>
</form>
</body></html>
