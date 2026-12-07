<?php
// logout.php: cierre completo de la sesión
session_start();
$_SESSION = [];                                               // 1) vaciar variables
$p = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']); // 2) borrar la cookie
session_destroy();                                            // 3) destruir el archivo
header('Location: login.php');
exit;
