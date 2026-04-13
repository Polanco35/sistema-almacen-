<?php
$titulo = "Panel Principal";
include 'includes/header.php';

require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAutenticacion();

$nombre_usuario = $_SESSION['usuario_nombre'] ?? 'Usuario';

// --- CONSULTAS ---
$res_hoy = $conn->query("SELECT SUM(total) as total_hoy, COUNT(*) as cant_ventas FROM ventas WHERE DATE(fecha) = CURDATE()")->fetch_assoc();
$total_hoy = $res_hoy['total_hoy'] ?? 0;
$cant_ventas_hoy = $res_hoy['cant_ventas'] ?? 0;

$res_deuda = $conn->query("SELECT SUM(total - monto_pagado) as deuda_total FROM ventas WHERE estado_pago != 'pagado'")->fetch_assoc();
$deuda_total = $res_deuda['deuda_total'] ?? 0;

$productos_bajo = $conn->query("SELECT id, codigo, nombre, stock FROM productos WHERE stock <= 5 ORDER BY stock ASC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

$ultimas_ventas = $conn->query("SELECT v.id, v.fecha, v.total, v.estado_pago, c.nombre as cliente_nombre 
                FROM ventas v 
                LEFT JOIN clientes c ON v.cliente_id = c.id 
                ORDER BY v.fecha DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
?>

<div class="container">
    
    <!-- KPI Row -->
    <div class="grid grid-stats">
        <div class="card stat-card">
            <div class="stat-icon" style="background: var(--accent-green);">💰</div>
            <div class="stat-info">
                <h3>Ventas de Hoy</h3>
                <p>$<?= number_format($total_hoy, 2) ?></p>
                <small><?= $cant_ventas_hoy ?> transacciones</small>
            </div>
        </div>
        
        <div class="card stat-card">
            <div class="stat-icon" style="background: var(--accent-blue);">💳</div>
            <div class="stat-info">
                <h3>Por Cobrar</h3>
                <p>$<?= number_format($deuda_total, 2) ?></p>
                <small>Créditos activos</small>
            </div>
        </div>

        <div class="card stat-card">
            <div class="stat-icon" style="background: var(--accent-orange);">⚠️</div>
            <div class="stat-info">
                <h3>Alertas Stock</h3>
                <p><?= count($productos_bajo) ?></p>
                <small>Productos por agotar</small>
            </div>
        </div>

        <div class="card stat-card">
            <div class="stat-icon" style="background: var(--sidebar-bg);">📦</div>
            <div class="stat-info">
                <h3>Inventario</h3>
                <p><?php echo $conn->query("SELECT COUNT(*) FROM productos")->fetch_row()[0]; ?></p>
                <small>Productos totales</small>
            </div>
        </div>
    </div>

    <!-- Main Section -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-top: 2rem;">
        
        <!-- Recent Activity -->
        <section class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3 style="font-weight: 700;">Ventas Recientes</h3>
                <a href="reportes.php" class="btn btn-primary" style="font-size: 0.8rem;">Ver Todo</a>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Estado</th>
                            <th style="text-align: right;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($ultimas_ventas as $v): ?>
                        <tr>
                            <td>#<?= str_pad($v['id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td><?= $v['cliente_nombre'] ?? 'Consumidor Final' ?></td>
                            <td>
                                <span class="badge <?= $v['estado_pago'] == 'pagado' ? 'badge-success' : 'badge-danger' ?>">
                                    <?= ucfirst($v['estado_pago']) ?>
                                </span>
                            </td>
                            <td style="text-align: right; font-weight: bold;">$<?= number_format($v['total'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($ultimas_ventas)): ?>
                        <tr><td colspan="4" style="text-align: center; color: var(--text-muted);">No hay ventas hoy</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Stock Alerts Shortlist -->
        <section class="card">
            <h3 style="margin-bottom: 1.5rem; font-weight: 700;">Stock Crítico</h3>
            <div class="table-container">
                <table>
                    <tbody>
                        <?php foreach($productos_bajo as $p): ?>
                        <tr>
                            <td>
                                <div style="font-weight: 600;"><?= htmlspecialchars($p['nombre']) ?></div>
                                <small style="color: var(--text-muted);"><?= $p['codigo'] ?></small>
                            </td>
                            <td style="text-align: right;">
                                <span class="badge <?= $p['stock'] == 0 ? 'badge-danger' : 'badge-warning' ?>">
                                    <?= $p['stock'] ?> disp.
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($productos_bajo)): ?>
                        <tr><td colspan="2" style="text-align: center; color: var(--accent-green);">Stock completo ✅</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <a href="productos.php" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">Gestionar Inventario</a>
        </section>

    </div>
</div>

<?php include 'includes/footer.php'; ?>