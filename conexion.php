<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'almacen';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Configurar la zona horaria de PHP (UTC-3)
date_default_timezone_set('America/Argentina/Buenos_Aires');

// Extender sesión para que no expire de inmediato (1 día de vida útil)
if (session_status() == PHP_SESSION_NONE) {
    $tiempo_vida = 1 * 24 * 60 * 60;
    ini_set('session.gc_maxlifetime', $tiempo_vida);
    session_set_cookie_params([
        'lifetime' => $tiempo_vida,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}
?>