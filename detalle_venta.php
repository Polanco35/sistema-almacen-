<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAutenticacion();

$id_venta = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_venta <= 0) {
    header('Location: reportes.php');
    exit;
}

$titulo = "Detalle de Venta";
include 'includes/header.php';

// Obtener información de la venta
$sql_venta = "SELECT v.*, c.nombre as cliente_nombre, c.documento as cliente_doc 
              FROM ventas v 
              LEFT JOIN clientes c ON v.cliente_id = c.id
              WHERE v.id = ?";
$stmt_venta = $conn->prepare($sql_venta);
$stmt_venta->bind_param("i", $id_venta);
$stmt_venta->execute();
$venta = $stmt_venta->get_result()->fetch_assoc();
$stmt_venta->close();

if (!$venta) {
    echo "<div class='container'><div class='alert alert-danger'>Venta no encontrada.</div></div>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="container">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Detalle de Venta #<?= $venta['id'] ?></h1>
            <p style="color: var(--text-muted);">Comprobante de transacción electrónica.</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="reportes.php" class="btn btn-secondary">Volver</a>
            <button onclick="window.print()" class="btn btn-primary">🖨️ Imprimir Ticket</button>
        </div>
    </div>

    <div class="grid" style="grid-template-columns: 1.5fr 1fr; gap: 2rem; margin-bottom: 2rem;">
        <!-- Info Cliente y Pago -->
        <div class="card">
            <h3 style="margin-bottom: 1.5rem; font-weight: 700;">Información General</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <small style="color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Cliente</small>
                    <div style="font-weight: 700; font-size: 1.1rem; margin-top: 0.3rem;">
                        <?= $venta['cliente_nombre'] ? htmlspecialchars($venta['cliente_nombre']) : 'Consumidor Final' ?>
                    </div>
                    <?php if($venta['cliente_doc']): ?>
                        <div style="color: var(--text-muted); font-size: 0.9rem;">Doc: <?= htmlspecialchars($venta['cliente_doc']) ?></div>
                    <?php endif; ?>
                </div>
                <div>
                    <small style="color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Método de Pago</small>
                    <div style="margin-top: 0.5rem;">
                        <?php if($venta['metodo_pago'] === 'tarjeta'): ?>
                            <span class="badge" style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe;">💳 Tarjeta</span>
                        <?php elseif($venta['metodo_pago'] === 'credito'): ?>
                            <span class="badge" style="background: #fffbeb; color: #92400e; border: 1px solid #fde68a;">📝 Crédito</span>
                        <?php else: ?>
                            <span class="badge" style="background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0;">💵 Efectivo</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div>
                    <small style="color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Fecha</small>
                    <div style="font-weight: 600; margin-top: 0.3rem;">
                        <?= date('d/m/Y', strtotime($venta['fecha'])) ?> <span style="color: var(--text-muted); font-weight: 400;"><?= date('H:i', strtotime($venta['fecha'])) ?></span>
                    </div>
                </div>
                <div>
                    <small style="color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Estado</small>
                    <div style="margin-top: 0.5rem;">
                        <?php if($venta['estado_pago'] === 'pagado'): ?>
                            <span class="badge badge-success">Pagado</span>
                        <?php elseif($venta['estado_pago'] === 'parcial'): ?>
                            <span class="badge" style="background: #fdf2f8; color: #9d174d; border: 1px solid #fbcfe8;">Abono Parcial</span>
                        <?php else: ?>
                            <span class="badge" style="background: #fee2e2; color: #991b1b; border: 1px solid #fecaca;">Pendiente</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resumen Financiero -->
        <div class="card" style="background: #f8f9fa;">
            <h3 style="margin-bottom: 1.5rem; font-weight: 700;">Resumen</h3>
            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                <span style="color: var(--text-muted);">Total Venta:</span>
                <span style="font-weight: 700;">$<?= number_format($venta['total'], 2) ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                <span style="color: var(--text-muted);">Monto Pagado:</span>
                <span style="font-weight: 700; color: var(--accent-green);">$<?= number_format($venta['monto_pagado'], 2) ?></span>
            </div>
            <div style="border-top: 2px solid var(--border); padding-top: 1rem; margin-top: 1rem; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 800;">SALDO:</span>
                <span style="font-size: 1.8rem; font-weight: 900; color: <?= ($venta['total'] - $venta['monto_pagado']) > 0 ? 'var(--accent-red)' : 'var(--accent-blue)' ?>;">
                    $<?= number_format($venta['total'] - $venta['monto_pagado'], 2) ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Tabla de Artículos -->
    <div class="card" style="margin-bottom: 2rem;">
        <h3 style="margin-bottom: 1.5rem; font-weight: 700;">Artículos Vendidos</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Descripción</th>
                        <th style="text-align: center;">Cantidad</th>
                        <th>Precio Unit.</th>
                        <th style="text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_detalle = "SELECT d.cantidad, d.precio_unitario, p.nombre, p.codigo
                                    FROM venta_detalles d 
                                    JOIN productos p ON d.producto_id = p.id 
                                    WHERE d.venta_id = ?";
                    $stmt_detalle = $conn->prepare($sql_detalle);
                    $stmt_detalle->bind_param("i", $id_venta);
                    $stmt_detalle->execute();
                    $result_detalle = $stmt_detalle->get_result();

                    while ($item = $result_detalle->fetch_assoc()) {
                        $subtotal = $item['cantidad'] * $item['precio_unitario'];
                        echo "<tr>";
                        echo "<td>
                                <div style='font-weight: 700;'>" . htmlspecialchars($item['nombre']) . "</div>
                                <small style='color: var(--text-muted);'>Cód: " . htmlspecialchars($item['codigo']) . "</small>
                              </td>";
                        echo "<td style='text-align: center;'><span class='badge' style='background: #eee;'>" . $item['cantidad'] . "</span></td>";
                        echo "<td>$" . number_format($item['precio_unitario'], 2) . "</td>";
                        echo "<td style='text-align: right; font-weight: 800; color: var(--accent-blue);'>$ " . number_format($subtotal, 2) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Historial de Abonos si es crédito -->
    <?php if ($venta['metodo_pago'] === 'credito'): ?>
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="font-weight: 700;">📈 Historial de Abonos</h3>
            <?php if ($venta['estado_pago'] != 'pagado'): ?>
                <a href="cobranzas.php?cliente_id=<?= $venta['cliente_id'] ?>" class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Abonar</a>
            <?php endif; ?>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Fecha de Pago</th>
                        <th>Monto Abonado</th>
                        <th style="text-align: right;">Método</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_pagos = "SELECT * FROM pagos_credito WHERE venta_id = ? ORDER BY fecha ASC";
                    $stmt_pagos = $conn->prepare($sql_pagos);
                    $stmt_pagos->bind_param("i", $id_venta);
                    $stmt_pagos->execute();
                    $res_pagos = $stmt_pagos->get_result();

                    if ($res_pagos->num_rows > 0) {
                        while ($pago = $res_pagos->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td style='color: var(--text-muted);'>" . date('d/m/Y H:i', strtotime($pago['fecha'])) . "</td>";
                            echo "<td style='font-weight: 700; color: var(--accent-green);'>$" . number_format($pago['monto'], 2) . "</td>";
                            echo "<td style='text-align: right; text-transform: uppercase; font-size: 0.75rem; font-weight: 700; color: var(--text-muted);'>" . $pago['metodo_pago'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3' style='text-align: center; padding: 2rem; color: var(--text-muted);'>No hay pagos registrados aún.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>