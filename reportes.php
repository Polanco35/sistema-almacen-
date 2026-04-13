<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAutenticacion();

$titulo = "Reportes de Ventas";
include 'includes/header.php';

// Procesar filtros (por defecto la fecha de hoy)
$hoy = date('Y-m-d');
$fecha_desde = isset($_GET['fecha_desde']) ? $_GET['fecha_desde'] : $hoy;
$fecha_hasta = isset($_GET['fecha_hasta']) ? $_GET['fecha_hasta'] : $hoy;

// Obtener datos
$sql = "SELECT v.id, v.fecha, v.total, v.metodo_pago FROM ventas v WHERE 1=1";
$params = [];
$types = "";

if (!empty($fecha_desde) && !empty($fecha_hasta)) {
    $sql .= " AND DATE(v.fecha) BETWEEN ? AND ?";
    $params[] = $fecha_desde;
    $params[] = $fecha_hasta;
    $types .= "ss";
}
$sql .= " ORDER BY v.fecha DESC";

$stmt = $conn->prepare($sql);
if ($types !== "") {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$ventas = [];
$total_efectivo = 0;
$total_tarjeta = 0;
$total_general = 0;

while ($row = $result->fetch_assoc()) {
    $ventas[] = $row;
    $total_general += $row['total'];
    if ($row['metodo_pago'] === 'tarjeta') {
        $total_tarjeta += $row['total'];
    } else {
        $total_efectivo += $row['total'];
    }
}
$stmt->close();
$cantidad_ventas = count($ventas);
?>

<div class="container">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Análisis de Ventas</h1>
            <p style="color: var(--text-muted);">Monitoreo de ingresos y métodos de pago.</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <button onclick="window.print()" class="btn btn-primary">🖨️ Exportar Reporte</button>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card" style="margin-bottom: 2rem;">
        <form method="get" style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 1.5rem; align-items: flex-end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label>Desde</label>
                <input type="date" class="form-control" name="fecha_desde" value="<?= $fecha_desde ?>">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label>Hasta</label>
                <input type="date" class="form-control" name="fecha_hasta" value="<?= $fecha_hasta ?>">
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="reportes.php" class="btn btn-secondary">Hoy</a>
            </div>
        </form>
    </div>

    <!-- KPIs -->
    <div class="grid grid-stats" style="margin-bottom: 2rem;">
        <div class="card stat-card" style="border-left: 5px solid var(--accent-blue);">
            <div class="stat-info">
                <h3>Ventas</h3>
                <p><?= $cantidad_ventas ?></p>
            </div>
        </div>
        <div class="card stat-card" style="border-left: 5px solid var(--accent-green);">
            <div class="stat-info">
                <h3>Efectivo</h3>
                <p>$<?= number_format($total_efectivo, 2) ?></p>
            </div>
        </div>
        <div class="card stat-card" style="border-left: 5px solid #3498db;">
            <div class="stat-info">
                <h3>Tarjeta</h3>
                <p>$<?= number_format($total_tarjeta, 2) ?></p>
            </div>
        </div>
        <div class="card stat-card" style="background: var(--nav-bg); color: white;">
            <div class="stat-info">
                <h3 style="color: rgba(255,255,255,0.6);">Total General</h3>
                <p style="color: white;">$<?= number_format($total_general, 2) ?></p>
            </div>
        </div>
    </div>

    <!-- Tabla -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; font-weight: 700;">Desglose de Operaciones</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Fecha y Hora</th>
                        <th>Importe Total</th>
                        <th>Medio de Pago</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ventas)): ?>
                        <tr><td colspan='5' style="text-align: center; padding: 3rem; color: var(--text-muted);">No hay operaciones en este periodo.</td></tr>
                    <?php else: ?>
                        <?php foreach ($ventas as $venta): ?>
                            <tr>
                                <td><span style="font-weight: 700; color: var(--accent-blue);">#<?= $venta['id'] ?></span></td>
                                <td>
                                    <div style="font-size: 0.9rem;"><?= date('d/m/Y', strtotime($venta['fecha'])) ?></div>
                                    <small style="color: var(--text-muted);"><?= date('H:i', strtotime($venta['fecha'])) ?></small>
                                </td>
                                <td style="font-weight: 800; font-size: 1.1rem;">$<?= number_format($venta['total'], 2) ?></td>
                                <td>
                                    <?php if($venta['metodo_pago'] === 'tarjeta'): ?>
                                        <span class="badge" style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe;">💳 Tarjeta</span>
                                    <?php else: ?>
                                        <span class="badge" style="background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0;">💵 Efectivo</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: right;">
                                    <a href='detalle_venta.php?id=<?= $venta['id'] ?>' class='btn btn-secondary' style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                        Ver Detalle
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>