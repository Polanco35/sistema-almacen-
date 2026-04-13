<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAutenticacion();

$id_cliente = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_cliente <= 0) {
    header('Location: clientes.php');
    exit;
}

$stmt = $conn->prepare("SELECT * FROM clientes WHERE id = ?");
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$cliente = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$cliente) {
    header('Location: clientes.php');
    exit;
}

$titulo = "Estado de Cuenta - " . htmlspecialchars($cliente['nombre']);
include 'includes/header.php';

// Calcular deuda
$sql_deuda = "SELECT SUM(total - monto_pagado) as total_deuda FROM ventas WHERE cliente_id = ? AND estado_pago != 'pagado'";
$stmt2 = $conn->prepare($sql_deuda);
$stmt2->bind_param("i", $id_cliente);
$stmt2->execute();
$deuda_res = $stmt2->get_result()->fetch_assoc();
$total_deuda = $deuda_res['total_deuda'] ?? 0;
$stmt2->close();
?>

<div class="container">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Estado de Cuenta</h1>
            <p style="color: var(--text-muted);">Resumen de movimientos y saldos pendientes.</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="clientes.php" class="btn btn-secondary">Volver</a>
            <button onclick="window.print()" class="btn btn-primary">🖨️ Imprimir</button>
        </div>
    </div>

    <div class="grid" style="grid-template-columns: 350px 1fr; gap: 2rem;">
        <!-- Perfil del Cliente -->
        <aside>
            <div class="card" style="text-align: center;">
                <div style="width: 80px; height: 80px; background: #eff6ff; color: var(--accent-blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.5rem;">
                    👤
                </div>
                <h2 style="font-weight: 800; margin-bottom: 0.5rem;"><?= htmlspecialchars($cliente['nombre']) ?></h2>
                <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 1.5rem;">Información del Cliente</p>
                
                <div style="text-align: left; margin-bottom: 2rem; border-top: 1px solid var(--border); padding-top: 1.5rem;">
                    <div style="margin-bottom: 1rem;">
                        <small style="font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Documento</small>
                        <div style="font-weight: 600;"><?= htmlspecialchars($cliente['documento'] ?: 'N/A') ?></div>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <small style="font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Teléfono</small>
                        <div style="font-weight: 600;"><?= htmlspecialchars($cliente['telefono'] ?: 'N/A') ?></div>
                    </div>
                </div>

                <div style="background: #fef2f2; padding: 1.5rem; border-radius: var(--radius); border: 1px solid #fecaca;">
                    <small style="color: #991b1b; font-weight: 700;">DEUDA TOTAL</small>
                    <div style="font-size: 2rem; font-weight: 900; color: #991b1b;">$<?= number_format($total_deuda, 2) ?></div>
                    <?php if($total_deuda > 0): ?>
                        <a href="cobranzas.php?cliente_id=<?= $id_cliente ?>" class="btn btn-primary" style="width: 100%; margin-top: 1rem; justify-content: center;">Abonar</a>
                    <?php endif; ?>
                </div>
            </div>
        </aside>

        <!-- Historial -->
        <main>
            <div class="card">
                <h3 style="margin-bottom: 1.5rem; font-weight: 700;">Historial de Ventas</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Folio</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Saldo</th>
                                <th>Estado</th>
                                <th style="text-align: right;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql_v = "SELECT * FROM ventas WHERE cliente_id = ? ORDER BY fecha DESC";
                            $stmt_v = $conn->prepare($sql_v);
                            $stmt_v->bind_param("i", $id_cliente);
                            $stmt_v->execute();
                            $res_v = $stmt_v->get_result();
                            
                            if ($res_v->num_rows > 0) {
                                while($v = $res_v->fetch_assoc()) {
                                    $saldo = $v['total'] - $v['monto_pagado'];
                                    echo "<tr>";
                                    echo "<td><span style='font-weight:700; color:var(--accent-blue);'>#{$v['id']}</span></td>";
                                    echo "<td style='color:var(--text-muted); font-size:0.9rem;'>" . date('d/m/Y', strtotime($v['fecha'])) . "</td>";
                                    echo "<td style='font-weight:700;'>$" . number_format($v['total'], 2) . "</td>";
                                    echo "<td><span style='font-weight:800; color:".($saldo > 0 ? 'var(--accent-red)' : 'var(--accent-green)')."'>$" . number_format($saldo, 2) . "</span></td>";
                                    echo "<td>";
                                    if ($v['estado_pago'] == 'pagado') echo '<span class="badge badge-success">Pagado</span>';
                                    elseif ($v['estado_pago'] == 'parcial') echo '<span class="badge" style="background:#fff7ed; color:#9a3412; border:1px solid #fed7aa;">Parcial</span>';
                                    else echo '<span class="badge" style="background:#fef2f2; color:#991b1b; border:1px solid #fecaca;">Pendiente</span>';
                                    echo "</td>";
                                    echo "<td style='text-align: right;'>
                                            <a href='detalle_venta.php?id={$v['id']}' class='btn btn-secondary' style='padding:0.4rem 0.8rem; font-size:0.8rem;'>Detalle</a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center; padding:3rem; color:var(--text-muted);'>No hay transacciones registradas.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
