<?php
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funciones.php';

requiereAutenticacion();

$response = ['success' => false, 'error' => '', 'html' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['index']) && isset($_POST['delta'])) {
    $index = (int)$_POST['index'];
    $delta = (int)$_POST['delta'];

    $carrito = $_SESSION['carrito'] ?? [];

    if (isset($carrito[$index])) {
        $nuevaCantidad = $carrito[$index]['cantidad'] + $delta;
        if ($nuevaCantidad < 1) {
            // Si la cantidad es menor a 1, eliminamos el producto
            unset($carrito[$index]);
            $carrito = array_values($carrito);
        } else {
            // Verificar stock
            $productoId = $carrito[$index]['id'];
            $stmt = $conn->prepare("SELECT stock FROM productos WHERE id = ?");
            $stmt->bind_param("i", $productoId);
            $stmt->execute();
            $result = $stmt->get_result();
            $producto = $result->fetch_assoc();
            if ($producto && $producto['stock'] >= $nuevaCantidad) {
                $carrito[$index]['cantidad'] = $nuevaCantidad;
            } else {
                $response['error'] = "Stock insuficiente. Máximo: " . $producto['stock'];
            }
            $stmt->close();
        }
        $_SESSION['carrito'] = $carrito;
        $response['success'] = true;
    } else {
        $response['error'] = 'Producto no encontrado en carrito';
    }
} else {
    $response['error'] = 'Solicitud inválida';
}

ob_start();
$carrito = $_SESSION['carrito'] ?? [];
include __DIR__ . '/includes/carrito_html.php';
$response['html'] = ob_get_clean();

header('Content-Type: application/json');
echo json_encode($response);
?>