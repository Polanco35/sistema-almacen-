<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

$titulo = "Mantenedor de Proveedores";
include 'includes/header.php';

$busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Proveedores</h1>
            <p style="color: var(--text-muted);">Gestione sus relaciones comerciales y suministros.</p>
        </div>
        <a href="proveedor_agregar.php" class="btn btn-primary">
            <span>🚚</span> Nuevo Proveedor
        </a>
    </div>

    <!-- Filtros -->
    <div class="card" style="margin-bottom: 2rem;">
        <form method="GET" action="proveedores.php" style="display: flex; gap: 1rem; align-items: center;">
            <div style="flex: 1;">
                <input type="text" name="q" class="form-control" placeholder="Buscar por nombre o documento..." value="<?= htmlspecialchars($busqueda) ?>">
            </div>
            <button type="submit" class="btn btn-primary">Buscar</button>
            <?php if ($busqueda !== ''): ?>
                <a href="proveedores.php" class="btn btn-secondary">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Tabla -->
    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Proveedor</th>
                        <th>Documento</th>
                        <th>Teléfono</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT id, nombre, documento, telefono FROM proveedores";
                $params = [];
                $types = "";
                
                if ($busqueda !== '') {
                    $sql .= " WHERE nombre LIKE ? OR documento LIKE ?";
                    $like = "%" . $busqueda . "%";
                    $params = [$like, $like];
                    $types = "ss";
                }
                $sql .= " ORDER BY nombre ASC";
                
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
                                    <div style='width: 35px; height: 35px; background: #e1fef1; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1rem; color: var(--accent-green);'>
                                        🚚
                                    </div>
                                    <div style='font-weight: 700;'>" . htmlspecialchars($row['nombre']) . "</div>
                                </div>
                              </td>";
                        echo "<td>" . ($row['documento'] ? htmlspecialchars($row['documento']) : 'N/A') . "</td>";
                        echo "<td>" . ($row['telefono'] ? htmlspecialchars($row['telefono']) : 'N/A') . "</td>";
                        echo "<td style='text-align: right;'>
                                <div style='display: flex; gap: 0.5rem; justify-content: flex-end;'>
                                    <a href='proveedor_editar.php?id=" . $row['id'] . "' class='btn' style='background: #f1f2f6; padding: 0.4rem;' title='Editar'>✏️</a>
                                    <a href='proveedor_eliminar.php?id=" . $row['id'] . "' class='btn' style='background: #f1f2f6; padding: 0.4rem; color: var(--accent-red);' onclick='return confirm(\"¿Eliminar?\")' title='Eliminar'>🗑️</a>
                                </div>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align: center; padding: 3rem; color: var(--text-muted);'>No se encontraron proveedores.</td></tr>";
                }
                if (isset($stmt)) $stmt->close();
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
