<?php
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funciones.php';
requiereAutenticacion();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['index'], $_POST['accion'])) {
    $index = (int)$_POST['index'];
    $accion = $_POST['accion'];
    
    if (isset($_SESSION['carrito'][$index])) {
        $producto = &$_SESSION['carrito'][$index];
        
        // Obtener stock actual desde la BD para validar
        $stmt = $conn->prepare("SELECT stock FROM productos WHERE id = ?");
        $stmt->bind_param("i", $producto['id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $dbProducto = $result->fetch_assoc();
        $stmt->close();
        
        if ($accion === 'aumentar') {
            if ($producto['cantidad'] + 1 <= $dbProducto['stock']) {
                $producto['cantidad']++;
            } else {
                // Opcional: enviar mensaje de error
            }
        } elseif ($accion === 'disminuir') {
            if ($producto['cantidad'] > 1) {
                $producto['cantidad']--;
            } else {
                // Si queda 1 y se disminuye, podríamos eliminar el producto
                // Por ahora no hacemos nada, pero podrías llamar a quitar
            }
        }
    }
}

// Devolver HTML actualizado
ob_start();
include __DIR__ . '/includes/carrito_html.php';
echo ob_get_clean();
?>