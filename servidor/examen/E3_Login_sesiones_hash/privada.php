<?php
// privada.php
session_start();
const MAX_INACTIVIDAD = 600;                       // 10 minutos
if (!isset($_SESSION['usuario'])) { header('Location: login.php'); exit; }
if (time() - ($_SESSION['ultima_actividad'] ?? 0) > MAX_INACTIVIDAD) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php?caducada=1');
    exit;
}
$_SESSION['ultima_actividad'] = time();            // renovar el plazo
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Privada</title></head><body>
<h1>Bienvenido, <?= htmlspecialchars($_SESSION['usuario'], ENT_QUOTES, 'UTF-8') ?></h1>
<a href="logout.php">Cerrar sesión</a></body></html>
