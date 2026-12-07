<?php
// login.php
session_start();                                   // antes de cualquier salida
require_once 'conexion.php';
if (isset($_SESSION['usuario'])) { header('Location: privada.php'); exit; }
$error = isset($_GET['caducada']) ? 'Sesión cerrada por 10 minutos de inactividad.' : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $pdo->prepare('SELECT usuario, password FROM usuarios WHERE usuario = ?');
    $st->execute([trim($_POST['usuario'] ?? '')]);
    $fila = $st->fetch();                          // array o false
    if ($fila && password_verify($_POST['password'] ?? '', $fila['password'])) {
        session_regenerate_id(true);               // evita la fijación de sesión
        $_SESSION['usuario'] = $fila['usuario'];
        $_SESSION['ultima_actividad'] = time();
        header('Location: privada.php');
        exit;
    }
    $error = 'Usuario o contraseña incorrectos.';  // mensaje genérico
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Login</title></head><body>
<h1>Acceso</h1><p style="color:red"><?= e($error) ?></p>
<form method="post">
  <input name="usuario" placeholder="Usuario" required>
  <input type="password" name="password" placeholder="Contraseña" required>
  <button>Entrar</button>
</form><a href="registro.php">Registrarse</a></body></html>
