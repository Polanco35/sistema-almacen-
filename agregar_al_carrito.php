<?php
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funciones.php';

requiereAutenticacion();

$response = ['success' => false, 'error' => '', 'html' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['codigo'])) {
    $codigo = trim($_POST['codigo']);
    $cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 1;
    if ($cantidad < 1) $cantidad = 1;

    // Buscar producto por código
    $stmt = $conn->prepare("SELECT id, codigo, nombre, precio, stock FROM productos WHERE codigo = ?");
    $stmt->bind_param("s", $codigo);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($producto = $result->fetch_assoc()) {
        // Verificar stock suficiente (considerando lo que ya hay en carrito)
        $carrito = $_SESSION['carrito'] ?? [];
        $cantidadEnCarrito = 0;
        foreach ($carrito as $item) {
            if ($item['id'] == $producto['id']) {
                $cantidadEnCarrito += $item['cantidad'];
            }
        }
        if ($producto['stock'] >= ($cantidadEnCarrito + $cantidad)) {
            // Agregar al carrito
            $encontrado = false;
            foreach ($carrito as &$item) {
                if ($item['id'] == $producto['id']) {
                    $item['cantidad'] += $cantidad;
                    $encontrado = true;
                    break;
                }
            }
            unset($item); // KEY FIX: destroy the reference to prevent altering the array on next loops
            if (!$encontrado) {
                $carrito[] = [
                    'id' => $producto['id'],
                    'codigo' => $producto['codigo'],
                    'nombre' => $producto['nombre'],
                    'precio' => $producto['precio'],
                    'cantidad' => $cantidad
                ];
            }
            $_SESSION['carrito'] = $carrito;
            $response['success'] = true;
        } else {
            $response['error'] = "Stock insuficiente. Disponible: {$producto['stock']}";
        }
    } else {
        $response['error'] = "Producto no encontrado con código: $codigo";
    }
    $stmt->close();
} else {
    $response['error'] = 'Solicitud inválida';
}

// Generar el HTML del carrito actualizado
ob_start();
$carrito = $_SESSION['carrito'] ?? [];
include __DIR__ . '/includes/carrito_html.php';
$response['html'] = ob_get_clean();

header('Content-Type: application/json');
echo json_encode($response);
?>