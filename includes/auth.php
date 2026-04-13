<?php
// Iniciar sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    $tiempo_vida = 1 * 24 * 60 * 60; // 1 día
    ini_set('session.gc_maxlifetime', $tiempo_vida);
    session_set_cookie_params([
        'lifetime' => $tiempo_vida,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

/**
 * Verifica si el usuario está autenticado.
 * @return bool
 */
function estaAutenticado() {
    return isset($_SESSION['usuario_id']);
}

/**
 * Redirige a login si no está autenticado.
 */
function requiereAutenticacion() {
    if (!estaAutenticado()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Verifica si el usuario tiene rol de administrador.
 * @return bool
 */
function esAdmin() {
    return isset($_SESSION['usuario_rol']) && $_SESSION['usuario_rol'] === 'admin';
}

/**
 * Redirige si no es admin.
 */
function requiereAdmin() {
    requiereAutenticacion();
    if (!esAdmin()) {
        header('Location: caja.php');
        exit;
    }
}

/**
 * Redirige si no es cajero (para páginas solo cajero, pero en este caso caja es para ambos)
 * Se puede usar según necesidad.
 */
function requiereCajero() {
    requiereAutenticacion();
    if (!esAdmin() && $_SESSION['usuario_rol'] !== 'cajero') {
        $_SESSION['mensaje'] = "Acceso denegado.";
        $_SESSION['tipo_mensaje'] = "danger";
        header('Location: index.php');
        exit;
    }
}
?>