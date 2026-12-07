<?php
// inscripcion.php
declare(strict_types=1);
date_default_timezone_set('Europe/Madrid');
const FICHERO = 'inscripciones.txt';
$cursos = ['php' => 'PHP', 'laravel' => 'Laravel', 'mysql' => 'MySQL'];
$interesesValidos = ['web', 'bd', 'movil'];

// Escapar SIEMPRE al mostrar (evita XSS)
function e(string $t): string { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); }

$errores = [];
$ok = false;
$vacio = ['nombre'=>'','email'=>'','dni'=>'','edad'=>'','curso'=>'','modalidad'=>'','intereses'=>[],'comentario'=>''];
$d = $vacio;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) Recoger y limpiar
    $d['nombre']     = trim($_POST['nombre'] ?? '');
    $d['email']      = trim($_POST['email'] ?? '');
    $d['dni']        = strtoupper(trim($_POST['dni'] ?? ''));
    $d['edad']       = trim($_POST['edad'] ?? '');
    $d['curso']      = $_POST['curso'] ?? '';
    $d['modalidad']  = $_POST['modalidad'] ?? '';   // radio: no llega si no se marca
    $d['intereses']  = $_POST['intereses'] ?? [];   // checkbox[]: llega como array
    $d['comentario'] = trim($_POST['comentario'] ?? '');

    // 2) Validar (el HTML se puede saltar; PHP no)
    if (!preg_match('/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]{2,50}$/u', $d['nombre'])) $errores['nombre'] = 'Solo letras (2-50).';
    if (filter_var($d['email'], FILTER_VALIDATE_EMAIL) === false)      $errores['email'] = 'E-mail no válido.';
    if (!preg_match('/^\d{8}[A-Z]$/', $d['dni']))                      $errores['dni'] = '8 números y una letra.';
    $edad = filter_var($d['edad'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 16, 'max_range' => 99]]);
    if ($edad === false)                                                $errores['edad'] = 'Edad entre 16 y 99.';
    if (!array_key_exists($d['curso'], $cursos))                        $errores['curso'] = 'Elige un curso.';
    if (!in_array($d['modalidad'], ['presencial', 'online'], true))     $errores['modalidad'] = 'Elige modalidad.';
    if (!is_array($d['intereses']) || array_diff($d['intereses'], $interesesValidos)) $errores['intereses'] = 'Intereses no válidos.';
    if (strlen($d['comentario']) > 200)                              $errores['comentario'] = 'Máximo 200 caracteres.';

    // 3) Sin errores: añadir una línea al fichero sin borrar lo anterior
    if (!$errores) {
        $linea = date('d/m/Y H:i') . " | {$d['nombre']} | {$d['email']} | {$d['dni']} | $edad | "
               . $cursos[$d['curso']] . " | {$d['modalidad']} | " . (implode(',', $d['intereses']) ?: '-') . PHP_EOL;
        file_put_contents(FICHERO, $linea, FILE_APPEND | LOCK_EX);
        $ok = true;
        $d = $vacio;   // vaciar el formulario
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Inscripción</title>
<style>.error{color:red} label{display:block;margin-top:6px}</style></head>
<body>
<h1>Inscripción a cursos</h1>
<?php if ($ok): ?><p style="color:green">Inscripción guardada.</p><?php endif; ?>
<form method="post">
  <label>Nombre <input name="nombre" value="<?= e($d['nombre']) ?>" required></label>
  <span class="error"><?= $errores['nombre'] ?? '' ?></span>
  <label>E-mail <input type="email" name="email" value="<?= e($d['email']) ?>" required></label>
  <span class="error"><?= $errores['email'] ?? '' ?></span>
  <label>DNI <input name="dni" pattern="[0-9]{8}[A-Za-z]" value="<?= e($d['dni']) ?>" required></label>
  <span class="error"><?= $errores['dni'] ?? '' ?></span>
  <label>Edad <input type="number" name="edad" min="16" max="99" value="<?= e($d['edad']) ?>" required></label>
  <span class="error"><?= $errores['edad'] ?? '' ?></span>
  <label>Curso
    <select name="curso">
      <option value="">-- elige --</option>
      <?php foreach ($cursos as $clave => $texto): ?>
        <option value="<?= $clave ?>" <?= $d['curso'] === $clave ? 'selected' : '' ?>><?= $texto ?></option>
      <?php endforeach; ?>
    </select></label>
  <span class="error"><?= $errores['curso'] ?? '' ?></span>
  <p>Modalidad:
    <label><input type="radio" name="modalidad" value="presencial" <?= $d['modalidad'] === 'presencial' ? 'checked' : '' ?>> Presencial</label>
    <label><input type="radio" name="modalidad" value="online" <?= $d['modalidad'] === 'online' ? 'checked' : '' ?>> Online</label>
    <span class="error"><?= $errores['modalidad'] ?? '' ?></span></p>
  <p>Intereses:
    <?php foreach ($interesesValidos as $i): ?>
      <label><input type="checkbox" name="intereses[]" value="<?= $i ?>" <?= in_array($i, (array)$d['intereses'], true) ? 'checked' : '' ?>> <?= $i ?></label>
    <?php endforeach; ?>
    <span class="error"><?= $errores['intereses'] ?? '' ?></span></p>
  <label>Comentario <textarea name="comentario" maxlength="200"><?= e($d['comentario']) ?></textarea></label>
  <span class="error"><?= $errores['comentario'] ?? '' ?></span>
  <button type="submit">Enviar</button>
</form>
<h2>Inscritos</h2>
<?php if (file_exists(FICHERO)): ?>
  <pre><?= e(file_get_contents(FICHERO)) ?></pre>
<?php else: ?><p>Todavía no hay inscripciones.</p><?php endif; ?>
</body></html>
