<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAutenticacion();

if (empty($_SESSION['carrito'])) {
    header('Location: caja.php');
    exit;
}

// Validar método de pago y cliente
$metodo_pago = isset($_POST['metodo_pago']) ? $_POST['metodo_pago'] : 'efectivo';
if (!in_array($metodo_pago, ['efectivo', 'tarjeta', 'credito'])) {
    $metodo_pago = 'efectivo'; // fallback
}
$cliente_id = (isset($_POST['cliente_id']) && is_numeric($_POST['cliente_id']) && $_POST['cliente_id'] > 0) ? (int)$_POST['cliente_id'] : null;
$monto_recibido = isset($_POST['monto_recibido']) ? (float)$_POST['monto_recibido'] : 0.00;


// Calcular total e integridad del carrito
$total = 0;
foreach ($_SESSION['carrito'] as $item) {
    if (!isset($item['id']) || empty($item['id'])) {
        $_SESSION['mensaje'] = "Error: El carrito contiene productos sin ID válido.";
        $_SESSION['tipo_mensaje'] = "danger";
        header('Location: caja.php');
        exit;
    }
    $total += $item['precio'] * $item['cantidad'];
}

// Iniciar transacción explícita
$conn->begin_transaction();

try {
    // Definir estado_pago y monto_pagado_final
    $estado_pago = 'pagado';
    $monto_pagado_final = $total;
    
    if ($metodo_pago === 'credito') {
        if ($monto_recibido >= $total) {
            $estado_pago = 'pagado';
            $monto_pagado_final = $total;
        } elseif ($monto_recibido > 0) {
            $estado_pago = 'parcial';
            $monto_pagado_final = $monto_recibido;
        } else {
            $estado_pago = 'pendiente';
            $monto_pagado_final = 0;
        }
    } else {
        $estado_pago = 'pagado';
        $monto_pagado_final = $total;
    }

    // Insertar cabecera de la venta usando sentencias preparadas
    $fecha_actual = date('Y-m-d H:i:s');
    $stmt_venta = $conn->prepare("INSERT INTO ventas (fecha, total, metodo_pago, cliente_id, estado_pago, monto_pagado) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt_venta) {
        throw new Exception("Error en la preparación (ventas): " . $conn->error);
    }
    $stmt_venta->bind_param("sdsisd", $fecha_actual, $total, $metodo_pago, $cliente_id, $estado_pago, $monto_pagado_final);
    
    if (!$stmt_venta->execute()) {
        throw new Exception("Error al guardar la venta: " . $stmt_venta->error);
    }
    $venta_id = $stmt_venta->insert_id;
    $stmt_venta->close();

    // Si es crédito y hubo abono, registrarlo
    if ($metodo_pago === 'credito' && $monto_pagado_final > 0 && $monto_pagado_final < $total) {
        $stmt_abono = $conn->prepare("INSERT INTO pagos_credito (venta_id, monto, metodo_pago) VALUES (?, ?, 'efectivo')");
        $stmt_abono->bind_param("id", $venta_id, $monto_pagado_final);
        $stmt_abono->execute();
        $stmt_abono->close();
    }

    // Preparar sentencias para detalles y stock
    $stmt_detalle = $conn->prepare("INSERT INTO venta_detalles (venta_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
    if (!$stmt_detalle) {
        throw new Exception("Error en la preparación (detalles): " . $conn->error);
    }
    $stmt_stock = $conn->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
    if (!$stmt_stock) {
        throw new Exception("Error en la preparación (stock): " . $conn->error);
    }

    // Insertar cada detalle de venta y actualizar su stock
    foreach ($_SESSION['carrito'] as $item) {
        $producto_id = (int)$item['id'];
        $cantidad = (int)$item['cantidad'];
        $precio = (float)$item['precio'];

        // Detalle de la venta
        $stmt_detalle->bind_param("iiid", $venta_id, $producto_id, $cantidad, $precio);
        if (!$stmt_detalle->execute()) {
            throw new Exception("Error al guardar detalles: " . $stmt_detalle->error);
        }

        // Descontar stock
        $stmt_stock->bind_param("ii", $cantidad, $producto_id);
        if (!$stmt_stock->execute()) {
            throw new Exception("Error al descontar stock: " . $stmt_stock->error);
        }
        
        // Verificar que el producto exista y se haya descontado
        if ($stmt_stock->affected_rows === 0) {
            throw new Exception("Error: No se pudo descontar stock. Producto ID $producto_id no encontrado o no tiene stock para descontar.");
        }
    }
    
    $stmt_detalle->close();
    $stmt_stock->close();

    // Confirmar transacción (commit)
    $conn->commit();

    // Vaciar el carrito
    $_SESSION['carrito'] = [];

    // Redirigir indicando éxito
    header('Location: caja.php?venta_exitosa=1');
    exit;

} catch (Exception $e) {
    // Si sucede un error, deshacer todas las operaciones (rollback)
    $conn->rollback();
    
    // Almacenar el mensaje de error y redirigir
    $_SESSION['mensaje'] = $e->getMessage();
    $_SESSION['tipo_mensaje'] = "danger";
    header('Location: caja.php?venta_error=1');
    exit;
}
?>