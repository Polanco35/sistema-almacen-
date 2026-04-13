<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

$id_compra = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_compra <= 0) {
    header('Location: compras.php');
    exit;
}

$titulo = "Detalle de Compra";
include 'includes/header.php';

// Obtener info principal
$sql = "SELECT c.*, p.nombre as prov_nombre, p.documento as prov_doc 
        FROM compras c 
        INNER JOIN proveedores p ON c.proveedor_id = p.id 
        WHERE c.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_compra);
$stmt->execute();
$compra = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$compra) {
    echo "<div class='container'><div class='alert alert-danger'>Compra no encontrada.</div></div>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="container">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Detalle de Compra #<?= $compra['id'] ?></h1>
            <p style="color: var(--text-muted);">Información del ingreso de mercadería.</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="compras.php" class="btn btn-secondary">Volver</a>
            <button onclick="window.print()" class="btn btn-primary">Imprimir</button>
        </div>
    </div>

    <div class="grid" style="grid-template-columns: 2fr 1fr; margin-bottom: 2rem;">
        <div class="card">
            <h3 style="margin-bottom: 1.5rem; font-weight: 700;">Información del Proveedor</h3>
            <div style="display: flex; gap: 2rem;">
                <div style="flex: 1;">
                    <small style="color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Razón Social</small>
                    <div style="font-size: 1.2rem; font-weight: 700;"><?= htmlspecialchars($compra['prov_nombre']) ?></div>
                </div>
                <div style="flex: 1;">
                    <small style="color: var(--text-muted); font-weight: 700; text-transform: uppercase;">Documento / RUT</small>
                    <div style="font-size: 1.1rem;"><?= htmlspecialchars($compra['prov_doc']) ?></div>
                </div>
            </div>
        </div>
        <div class="card">
            <h3 style="margin-bottom: 1.5rem; font-weight: 700;">Resumen</h3>
            <div style="margin-bottom: 1rem;">
                <small style="color: var(--text-muted); font-weight: 700;">FECHA:</small>
                <div><?= date('d/m/Y H:i', strtotime($compra['fecha'])) ?></div>
            </div>
            <div style="margin-bottom: 1rem;">
                <small style="color: var(--text-muted); font-weight: 700;">COMPROBANTE:</small>
                <div><?= $compra['comprobante'] ? htmlspecialchars($compra['comprobante']) : 'N/A' ?></div>
            </div>
            <div style="border-top: 2px solid var(--border); padding-top: 1rem;">
                <small style="color: var(--text-muted); font-weight: 700;">TOTAL:</small>
                <div style="font-size: 2rem; font-weight: 900; color: var(--accent-green);">$<?= number_format($compra['total'], 2) ?></div>
            </div>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-bottom: 1.5rem; font-weight: 700;">Productos Ingresados</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th style="text-align: center;">Cantidad</th>
                        <th>Costo Unitario</th>
                        <th style="text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_det = "SELECT cd.*, p.nombre, p.codigo 
                                FROM compra_detalles cd 
                                INNER JOIN productos p ON cd.producto_id = p.id 
                                WHERE cd.compra_id = ?";
                    $stmt_det = $conn->prepare($sql_det);
                    $stmt_det->bind_param("i", $id_compra);
                    $stmt_det->execute();
                    $detalles = $stmt_det->get_result();
                    
                    if ($detalles->num_rows > 0) {
                        while ($item = $detalles->fetch_assoc()) {
                            $subtotal = $item['cantidad'] * $item['precio_costo'];
                            echo "<tr>";
                            echo "<td>
                                    <div style='font-weight: 700;'>" . htmlspecialchars($item['nombre']) . "</div>
                                    <small style='color: var(--text-muted);'>Cód: " . htmlspecialchars($item['codigo']) . "</small>
                                  </td>";
                            echo "<td style='text-align: center;'><span class='badge' style='background: #eee;'>" . $item['cantidad'] . "</span></td>";
                            echo "<td>$" . number_format($item['precio_costo'], 2) . "</td>";
                            echo "<td style='text-align: right; font-weight: 800; color: var(--accent-green);'>$" . number_format($subtotal, 2) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align: center; padding: 3rem; color: var(--text-muted);'>No hay registros de productos.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
