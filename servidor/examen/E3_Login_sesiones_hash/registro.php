<?php
// registro.php
require_once 'conexion.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['usuario'] ?? '');
    $p = $_POST['password'] ?? '';
    if (!preg_match('/^\w{4,30}$/', $u)) {
        $msg = 'Usuario: 4-30 letras, números o _.';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,20}$/', $p)) {
        $msg = 'Contraseña: 8-20 con minúscula, mayúscula, número y especial.';
    } else {
        try {
            $st = $pdo->prepare('INSERT INTO usuarios (usuario, password) VALUES (?, ?)');
            $st->execute([$u, password_hash($p, PASSWORD_DEFAULT)]);   // solo se guarda el hash
            $msg = 'Usuario creado.';
        } catch (PDOException $e) {
            // 23000: restricción violada (usuario UNIQUE repetido)
            $msg = $e->getCode() == 23000 ? 'Ese usuario ya existe.' : 'Error al registrar.';
        }
    }
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Registro</title></head><body>
<h1>Registro</h1><p><?= e($msg) ?></p>
<form method="post">
  <input name="usuario" placeholder="Usuario" required>
  <input type="password" name="password" placeholder="Contraseña" required>
  <button>Registrar</button>
</form><a href="login.php">Ir al login</a></body></html>
