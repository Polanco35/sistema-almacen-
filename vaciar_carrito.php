<?php
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funciones.php';
requiereAutenticacion();

$_SESSION['carrito'] = [];

ob_start();
include __DIR__ . '/includes/carrito_html.php';
echo ob_get_clean();
?>