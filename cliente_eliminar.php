<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAutenticacion(); // O requiereAdmin() según tu preferencia

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    try {
        $stmt = $conn->prepare("DELETE FROM clientes WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Cliente eliminado correctamente.";
            $_SESSION['tipo_mensaje'] = "success";
        } else {
            $_SESSION['mensaje'] = "Error al eliminar. Detalles: " . $conn->error;
            $_SESSION['tipo_mensaje'] = "danger";
        }
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        $_SESSION['mensaje'] = "No se puede eliminar este cliente porque tiene ventas o pagos asociados a él. Error DB: " . $e->getMessage();
        $_SESSION['tipo_mensaje'] = "danger";
    }
}
header('Location: clientes.php');
exit;
?>
