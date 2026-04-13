<?php
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/auth.php';
requiereAutenticacion();

header('Content-Type: application/json');

$busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
if (strlen($busqueda) < 2) {
    echo json_encode([]);
    exit;
}

$like = "%" . $busqueda . "%";
// Buscar por coincidencia parcial en nombre o código
$stmt = $conn->prepare("SELECT codigo, nombre, precio, stock FROM productos WHERE nombre LIKE ? OR codigo LIKE ? ORDER BY nombre ASC LIMIT 10");
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$result = $stmt->get_result();

$productos = [];
while ($row = $result->fetch_assoc()) {
    $row['precio_f'] = number_format($row['precio'], 2);
    $productos[] = $row;
}
$stmt->close();

echo json_encode($productos);
?>
