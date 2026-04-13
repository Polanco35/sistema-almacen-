<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAutenticacion();

$titulo = "Directorio de Clientes";
include 'includes/header.php';

$busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Directorio de Clientes</h1>
            <p style="color: var(--text-muted);">Gestione la base de datos de clientes y monitoree sus estados de cuenta.</p>
        </div>
        <a href="cliente_agregar.php" class="btn btn-primary">
            <span>👤</span> Nuevo Cliente
        </a>
    </div>

    <!-- Filtros -->
    <div class="card" style="margin-bottom: 2rem;">
        <form method="GET" action="clientes.php" style="display: flex; gap: 1rem; align-items: center;">
            <div style="flex: 1;">
                <input type="text" name="q" class="form-control" placeholder="Buscar por nombre o documento..." value="<?= htmlspecialchars($busqueda) ?>">
            </div>
            <button type="submit" class="btn btn-primary">Buscar</button>
            <?php if ($busqueda !== ''): ?>
                <a href="clientes.php" class="btn btn-secondary">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Tabla -->
    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Documento</th>
                        <th>Teléfono</th>
                        <th>Estado de Cuenta</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT c.*, 
                               COALESCE(SUM(CASE WHEN v.estado_pago != 'pagado' THEN (v.total - v.monto_pagado) ELSE 0 END), 0) AS deuda_total 
                        FROM clientes c 
                        LEFT JOIN ventas v ON c.id = v.cliente_id ";
                
                $params = [];
                $types = "";
                
                if ($busqueda !== '') {
                    $sql .= " WHERE c.nombre LIKE ? OR c.documento LIKE ?";
                    $like = "%" . $busqueda . "%";
                    $params = [$like, $like];
                    $types = "ss";
                }
                $sql .= " GROUP BY c.id ORDER BY c.nombre ASC";
                
                $stmt = $conn->prepare($sql);
                if ($busqueda !== '') {
                    $stmt->bind_param($types, ...$params);
                }
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>
                                <div style='display: flex; align-items: center; gap: 12px;'>
                                    <div style='width: 35px; height: 35px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.8rem; color: var(--accent-blue);'>
                                        " . strtoupper(substr($row['nombre'], 0, 1)) . "
                                    </div>
                                    <div style='font-weight: 700;'>" . htmlspecialchars($row['nombre']) . "</div>
                                </div>
                              </td>";
                        echo "<td>" . ($row['documento'] ? htmlspecialchars($row['documento']) : 'N/A') . "</td>";
                        echo "<td>" . ($row['telefono'] ? htmlspecialchars($row['telefono']) : 'N/A') . "</td>";
                        
                        if ($row['deuda_total'] > 0) {
                            echo "<td><span class='badge badge-danger'>Pendiente: $" . number_format($row['deuda_total'], 2) . "</span></td>";
                        } else {
                            echo "<td><span class='badge badge-success'>Al día</span></td>";
                        }

                        echo "<td style='text-align: right;'>
                                <div style='display: flex; gap: 0.5rem; justify-content: flex-end;'>
                                    <a href='estado_cuenta.php?id=" . $row['id'] . "' class='btn' style='background: #f1f2f6; padding: 0.4rem;' title='Estado de Cuenta'>📄</a>
                                    <a href='cliente_editar.php?id=" . $row['id'] . "' class='btn' style='background: #f1f2f6; padding: 0.4rem;' title='Editar'>✏️</a>
                                    <a href='cliente_eliminar.php?id=" . $row['id'] . "' class='btn' style='background: #f1f2f6; padding: 0.4rem; color: var(--accent-red);' onclick='return confirm(\"¿Eliminar?\")' title='Eliminar'>🗑️</a>
                                </div>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align: center; padding: 3rem; color: var(--text-muted);'>No se encontraron clientes.</td></tr>";
                }
                if (isset($stmt)) $stmt->close();
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
