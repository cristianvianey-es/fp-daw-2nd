<?php
// conexion.php: conexión reutilizable (require_once en cada página)
$dsn = 'mysql:host=localhost;dbname=biblioteca;charset=utf8mb4';
$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // errores como excepciones
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // filas como arrays asociativos
    PDO::ATTR_EMULATE_PREPARES   => false,                   // preparadas reales
];
try {
    $pdo = new PDO($dsn, 'appuser', '1234', $opciones);
} catch (PDOException $e) {
    error_log($e->getMessage());               // el error real va al log
    die('No se pudo conectar con la base de datos.');
}
function e($t): string { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }
