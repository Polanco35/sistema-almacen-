<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

$titulo = "Historial de Compras";
include 'includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Ingresos de Mercadería</h1>
            <p style="color: var(--text-muted);">Historial de adquisiciones y recepción de productos.</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="nueva_compra.php" class="btn btn-primary">
                <span>➕</span> Registrar Compra
            </a>
        </div>
    </div>

    <!-- Tabla de Compras -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; font-weight: 700;">Registro de Adquisiciones</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>N° Compra</th>
                        <th>Fecha de Ingreso</th>
                        <th>Proveedor</th>
                        <th>Comprobante</th>
                        <th>Total Inversión</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT c.id, c.fecha, c.total, c.comprobante, p.nombre as proveedor_nombre 
                        FROM compras c 
                        INNER JOIN proveedores p ON c.proveedor_id = p.id 
                        ORDER BY c.fecha DESC LIMIT 50";
                
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td><span style='font-weight: 700; color: var(--accent-blue);'>#" . $row['id'] . "</span></td>";
                        echo "<td>
                                <div style='font-size: 0.9rem;'>" . date('d/m/Y', strtotime($row['fecha'])) . "</div>
                                <small style='color: var(--text-muted);'>" . date('H:i', strtotime($row['fecha'])) . "</small>
                              </td>";
                        echo "<td><div style='font-weight: 700;'>" . htmlspecialchars($row['proveedor_nombre']) . "</div></td>";
                        echo "<td>" . ($row['comprobante'] ? '<span class="badge" style="background:#eee;">' . htmlspecialchars($row['comprobante']) . '</span>' : 'N/A') . "</td>";
                        echo "<td><span style='font-weight: 800; color: var(--accent-green);'>$" . number_format($row['total'], 2) . "</span></td>";
                        echo "<td style='text-align: right;'>
                                <a href='detalle_compra.php?id=" . $row['id'] . "' class='btn btn-secondary' style='padding: 0.4rem 0.8rem; font-size: 0.8rem;'>
                                    Ver Detalle
                                </a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align: center; padding: 3rem; color: var(--text-muted);'>No hay registros de compras.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
