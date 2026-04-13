<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAutenticacion();

// Procesar abono (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['venta_id'], $_POST['monto'])) {
    $venta_id = (int)$_POST['venta_id'];
    $monto = (float)$_POST['monto'];
    $metodo_pago = in_array($_POST['metodo_pago'], ['efectivo', 'tarjeta']) ? $_POST['metodo_pago'] : 'efectivo';
    
    if ($venta_id > 0 && $monto > 0) {
        $conn->begin_transaction();
        try {
            $sql = "SELECT total, monto_pagado FROM ventas WHERE id = ? FOR UPDATE";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $venta_id);
            $stmt->execute();
            $res = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            
            if ($res) {
                $deuda_actual = $res['total'] - $res['monto_pagado'];
                if ($monto > $deuda_actual) {
                    $monto = $deuda_actual; // Evitar abonar más de la deuda
                }
                
                $nuevo_pagado = $res['monto_pagado'] + $monto;
                $nuevo_estado = ($nuevo_pagado >= $res['total'] - 0.01) ? 'pagado' : 'parcial';
                
                $stmt_upd = $conn->prepare("UPDATE ventas SET monto_pagado = ?, estado_pago = ? WHERE id = ?");
                $stmt_upd->bind_param("dsi", $nuevo_pagado, $nuevo_estado, $venta_id);
                $stmt_upd->execute();
                
                $stmt_abono = $conn->prepare("INSERT INTO pagos_credito (venta_id, monto, metodo_pago) VALUES (?, ?, ?)");
                $stmt_abono->bind_param("ids", $venta_id, $monto, $metodo_pago);
                $stmt_abono->execute();
                
                $conn->commit();
                $_SESSION['mensaje'] = "Abono de $" . number_format($monto, 2) . " registrado exitosamente.";
                $_SESSION['tipo_mensaje'] = "success";
            }
        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['mensaje'] = "Error al procesar abono.";
            $_SESSION['tipo_mensaje'] = "danger";
        }
        $filtro = isset($_GET['cliente_id']) ? "?cliente_id=".(int)$_GET['cliente_id'] : "";
        header("Location: cobranzas.php" . $filtro);
        exit;
    }
}

$titulo = "Cobranzas";
include 'includes/header.php';

$clientes_list = $conn->query("SELECT id, nombre FROM clientes ORDER BY nombre ASC")->fetch_all(MYSQLI_ASSOC);
$filtro_cliente = isset($_GET['cliente_id']) && $_GET['cliente_id'] !== '' ? (int)$_GET['cliente_id'] : 0;
?>

<div class="container">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Gestión de Cobranzas</h1>
            <p style="color: var(--text-muted);">Administración de saldos pendientes y abonos.</p>
        </div>
        <a href="clientes.php" class="btn btn-secondary">Directorio de Clientes</a>
    </div>

    <!-- Filtro -->
    <div class="card" style="margin-bottom: 2rem;">
        <form method="GET" action="cobranzas.php" style="display: grid; grid-template-columns: 1fr auto; gap: 1.5rem; align-items: flex-end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label>Filtrar por Cliente</label>
                <select name="cliente_id" class="form-control">
                    <option value="">Todos los deudores</option>
                    <?php foreach($clientes_list as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $filtro_cliente == $c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <?php if($filtro_cliente > 0): ?>
                    <a href="cobranzas.php" class="btn btn-secondary">Limpiar</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Tabla de Deudas -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; font-weight: 700;">Cuentas por Cobrar</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Venta</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Subtotal</th>
                        <th>Abonado</th>
                        <th>Pendiente</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT v.id, v.fecha, v.total, v.monto_pagado, c.nombre as cliente_nombre, c.id as cliente_id 
                        FROM ventas v 
                        JOIN clientes c ON v.cliente_id = c.id 
                        WHERE v.estado_pago != 'pagado'";
                
                if ($filtro_cliente > 0) {
                    $sql .= " AND v.cliente_id = " . $filtro_cliente;
                }
                $sql .= " ORDER BY v.fecha ASC";
                
                $result = $conn->query($sql);
                $total_global_deuda = 0;

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $deuda = $row['total'] - $row['monto_pagado'];
                        $total_global_deuda += $deuda;
                        echo "<tr>";
                        echo "<td><span style='font-weight:700; color:var(--accent-blue);'>#V-{$row['id']}</span></td>";
                        echo "<td>
                                <div style='font-weight:700;'>" . htmlspecialchars($row['cliente_nombre']) . "</div>
                                <a href='estado_cuenta.php?id={$row['cliente_id']}' style='font-size:0.8rem; color:var(--accent-blue); text-decoration:none;'>Histórico</a>
                              </td>";
                        echo "<td style='color:var(--text-muted); font-size:0.9rem;'>" . date('d/m/Y', strtotime($row['fecha'])) . "</td>";
                        echo "<td>$" . number_format($row['total'], 2) . "</td>";
                        echo "<td style='color:var(--accent-green);'>$" . number_format($row['monto_pagado'], 2) . "</td>";
                        echo "<td><span style='font-weight:800; color:var(--accent-red);'>$" . number_format($deuda, 2) . "</span></td>";
                        echo "<td style='text-align: right;'>
                                <div style='display:flex; gap:0.5rem; justify-content:flex-end;'>
                                    <button class='btn btn-primary' style='padding:0.4rem 0.8rem; font-size:0.8rem;' onclick='abrirModalAbono({$row['id']}, $deuda)'>Abonar</button>
                                    <a href='detalle_venta.php?id={$row['id']}' class='btn btn-secondary' style='padding:0.4rem 0.8rem; font-size:0.8rem;'>Ver</a>
                                </div>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align:center; padding:4rem; color:var(--text-muted);'>
                            <div style='font-size:3rem; margin-bottom:1rem;'>✅</div>
                            <p style='font-weight:700;'>No hay deudas pendientes</p>
                          </td></tr>";
                }
                ?>
                </tbody>
                <?php if ($total_global_deuda > 0): ?>
                <tfoot>
                    <tr>
                        <th colspan="5" style="text-align: right; padding: 2rem;">TOTAL PENDIENTE:</th>
                        <th colspan="2" style="text-align: left; padding: 2rem;">
                            <span style="font-size: 1.8rem; font-weight: 900; color: var(--accent-red);">$<?= number_format($total_global_deuda, 2) ?></span>
                        </th>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<!-- Modal Abono (Nativo) -->
<div id="modalAbono" class="modal-overlay">
    <div class="modal-content-native" style="max-width: 450px;">
        <div class="modal-header-native">
            <h2 style="font-weight: 800;">💰 Registrar Abono</h2>
            <button class="btn-close-native" onclick="toggleModal('modalAbono', false)">✕</button>
        </div>
        <form method="POST">
            <input type="hidden" name="venta_id" id="abono_venta_id">
            
            <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: var(--radius); padding: 1.5rem; text-align: center; margin-bottom: 2rem;">
                <small style="color: #991b1b; font-weight: 700; text-transform: uppercase;">Deuda Actual</small>
                <div id="texto_deuda_actual" style="font-size: 2.2rem; font-weight: 900; color: #991b1b;">$0.00</div>
            </div>

            <div class="form-group">
                <label>Monto a Abonar</label>
                <input type="number" step="0.01" min="0.01" class="form-control" style="font-size: 1.5rem; font-weight: 700; text-align: center;" id="abono_monto" name="monto" required>
            </div>

            <div class="form-group">
                <label>Método de Pago</label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <label style="display: block;">
                        <input type="radio" name="metodo_pago" value="efectivo" checked style="display:none;" id="re">
                        <div class="btn-radio-native" onclick="selectRadio('re')">💵 Efectivo</div>
                    </label>
                    <label style="display: block;">
                        <input type="radio" name="metodo_pago" value="tarjeta" style="display:none;" id="rt">
                        <div class="btn-radio-native" onclick="selectRadio('rt')">💳 Tarjeta</div>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1.2rem; justify-content: center; margin-top: 2rem;" onclick="return confirm('¿Confirmar pago?')">
                PROCESAR ABONO
            </button>
        </form>
    </div>
</div>

<style>
.btn-radio-native {
    padding: 1rem;
    border: 2px solid var(--border);
    border-radius: var(--radius);
    text-align: center;
    cursor: pointer;
    font-weight: 700;
    transition: 0.2s;
}
input[type="radio"]:checked + .btn-radio-native {
    border-color: var(--accent-blue);
    background: #eff6ff;
    color: var(--accent-blue);
}
</style>

<script>
function toggleModal(id, show) {
    const m = document.getElementById(id);
    if (show) m.classList.add('modal-show');
    else m.classList.remove('modal-show');
}

function selectRadio(id) {
    document.getElementById(id).checked = true;
}

function abrirModalAbono(venta_id, deuda_maxima) {
    document.getElementById('abono_venta_id').value = venta_id;
    document.getElementById('texto_deuda_actual').innerText = '$' + deuda_maxima.toFixed(2);
    
    const input = document.getElementById('abono_monto');
    input.value = deuda_maxima.toFixed(2);
    input.max = deuda_maxima;
    
    toggleModal('modalAbono', true);
    setTimeout(() => { input.focus(); input.select(); }, 100);
}

// Cerrar al hacer clic fuera
window.onclick = function(e) {
    if (e.target.classList.contains('modal-overlay')) e.target.classList.remove('modal-show');
}
</script>

<?php include 'includes/footer.php'; ?>
