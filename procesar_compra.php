<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $proveedor_id = (int)$_POST['proveedor_id'];
    $comprobante = trim($_POST['comprobante']);
    
    if (empty($_SESSION['compra_carrito'])) {
        $_SESSION['mensaje'] = "Error: El detalle está vacío.";
        $_SESSION['tipo_mensaje'] = "danger";
        header('Location: nueva_compra.php');
        exit;
    }
    if ($proveedor_id <= 0) {
        $_SESSION['mensaje'] = "Error: Debe seleccionar un proveedor.";
        $_SESSION['tipo_mensaje'] = "danger";
        header('Location: nueva_compra.php');
        exit;
    }

    $total = 0;
    foreach ($_SESSION['compra_carrito'] as $item) {
        $total += $item['cantidad'] * $item['precio_costo'];
    }

    $conn->begin_transaction();
    try {
        $fecha = date('Y-m-d H:i:s');
        $stmt = $conn->prepare("INSERT INTO compras (proveedor_id, fecha, total, comprobante) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isds", $proveedor_id, $fecha, $total, $comprobante);
        $stmt->execute();
        $compra_id = $stmt->insert_id;
        
        $stmt_det = $conn->prepare("INSERT INTO compra_detalles (compra_id, producto_id, cantidad, precio_costo) VALUES (?, ?, ?, ?)");
        $stmt_upd = $conn->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
        
        foreach ($_SESSION['compra_carrito'] as $item) {
            $stmt_det->bind_param("iiid", $compra_id, $item['id'], $item['cantidad'], $item['precio_costo']);
            $stmt_det->execute();
            
            // Sumar stock
            $stmt_upd->bind_param("ii", $item['cantidad'], $item['id']);
            $stmt_upd->execute();
        }
        
        $conn->commit();
        $_SESSION['compra_carrito'] = []; // vaciar detalle
        $_SESSION['mensaje'] = "Compra registrada exitosamente. Se ha actualizado el inventario.";
        $_SESSION['tipo_mensaje'] = "success";
        header("Location: detalle_compra.php?id=$compra_id");
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['mensaje'] = "Error al procesar la compra: " . $e->getMessage();
        $_SESSION['tipo_mensaje'] = "danger";
        header('Location: nueva_compra.php');
        exit;
    }
} else {
    header('Location: nueva_compra.php');
    exit;
}
?>
