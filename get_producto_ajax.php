<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAutenticacion();

header('Content-Type: application/json');

$codigo = isset($_GET['codigo']) ? trim($_GET['codigo']) : '';

if (empty($codigo)) {
    echo json_encode(null);
    exit;
}

$stmt = $conn->prepare("SELECT p.id, p.codigo, p.nombre, p.precio, p.stock, p.categoria_id, p.marca_id, c.nombre as categoria_nombre, m.nombre as marca_nombre 
                        FROM productos p 
                        LEFT JOIN categorias c ON p.categoria_id = c.id 
                        LEFT JOIN marcas m ON p.marca_id = m.id 
                        WHERE p.codigo = ?");
$stmt->bind_param("s", $codigo);
$stmt->execute();
$result = $stmt->get_result();
$producto = $result->fetch_assoc();
$stmt->close();

echo json_encode($producto);
