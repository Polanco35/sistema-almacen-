<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    try {
        $stmt = $conn->prepare("DELETE FROM proveedores WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Proveedor eliminado correctamente.";
            $_SESSION['tipo_mensaje'] = "success";
        } else {
            $_SESSION['mensaje'] = "Error al eliminar el proveedor. Detalles: " . $conn->error;
            $_SESSION['tipo_mensaje'] = "danger";
        }
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        $_SESSION['mensaje'] = "No se puede eliminar este proveedor porque hay compras u otros registros asociados a él. Error DB: " . $e->getMessage();
        $_SESSION['tipo_mensaje'] = "danger";
    }
}
header('Location: proveedores.php');
exit;
?>
