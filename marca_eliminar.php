<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    try {
        $stmt = $conn->prepare("DELETE FROM marcas WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Marca eliminada correctamente.";
            $_SESSION['tipo_mensaje'] = "success";
        } else {
            $_SESSION['mensaje'] = "Error al eliminar la marca. Es posible que esté en uso por algunos productos. Detalles: " . $conn->error;
            $_SESSION['tipo_mensaje'] = "danger";
        }
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        $_SESSION['mensaje'] = "No se puede eliminar esta marca porque hay productos asociados a ella. Error DB: " . $e->getMessage();
        $_SESSION['tipo_mensaje'] = "danger";
    }
}
header('Location: marcas.php');
exit;
?>
