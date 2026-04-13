<?php
include 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();
$id = $_GET['id'] ?? 0;
if ($id) {
    $id = (int)$_GET['id']; // opcional, pero se puede forzar tipo
    $sql = "DELETE FROM productos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
header('Location: productos.php');
exit;
