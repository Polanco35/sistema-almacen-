<?php
include 'conexion.php';
$titulo = "Inventario de Productos";
require_once 'includes/auth.php';
requiereAdmin(); // Solo admin puede acceder
include 'includes/header.php';

$busqueda = isset($_GET['q']) ? trim($_GET['q']) : '';
?>

<div class="container">
    
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Inventario</h1>
            <p style="color: var(--text-muted);">Gestione el catálogo y controle los niveles de stock.</p>
        </div>
        <a href="producto_agregar.php" class="btn btn-primary">
            <span>➕</span> Nuevo Producto
        </a>
    </div>

    <!-- Filtros -->
    <div class="card" style="margin-bottom: 2rem;">
        <form method="GET" action="productos.php" style="display: flex; gap: 1rem; align-items: center;">
            <div style="flex: 1; position: relative;">
                <input type="text" name="q" class="form-control" placeholder="Buscar por nombre, código o marca..." value="<?= htmlspecialchars($busqueda) ?>">
            </div>
            <button type="submit" class="btn btn-primary">Buscar</button>
            <?php if ($busqueda !== ''): ?>
                <a href="productos.php" class="btn" style="background: var(--border); color: var(--text-main);">Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Tabla -->
    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Marca</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT p.id, p.codigo, p.nombre, p.precio, p.stock, c.nombre as categoria, m.nombre as marca FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id LEFT JOIN marcas m ON p.marca_id = m.id";
                $params = [];
                $types = "";
                
                if ($busqueda !== '') {
                    $sql .= " WHERE p.nombre LIKE ? OR p.codigo LIKE ? OR m.nombre LIKE ?";
                    $like = "%" . $busqueda . "%";
                    $params = [$like, $like, $like];
                    $types = "sss";
                }
                $sql .= " ORDER BY p.nombre ASC";
                
                $stmt = $conn->prepare($sql);
                if ($busqueda !== '') {
                    $stmt->bind_param($types, ...$params);
                }
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $stockClass = 'badge-success';
                        if($row['stock'] <= 0) $stockClass = 'badge-danger';
                        elseif($row['stock'] < 10) $stockClass = 'badge-warning';

                        echo "<tr>";
                        echo "<td>
                                <div style='font-weight: 700;'>" . htmlspecialchars($row['nombre']) . "</div>
                                <small style='color: var(--text-muted);'>#" . htmlspecialchars($row['codigo']) . "</small>
                              </td>";
                        echo "<td>" . ($row['categoria'] ? '<span class="badge" style="background:var(--border); color:var(--text-muted);">' . htmlspecialchars($row['categoria']) . '</span>' : 'N/A') . "</td>";
                        echo "<td>" . ($row['marca'] ? htmlspecialchars($row['marca']) : 'N/A') . "</td>";
                        echo "<td style='font-weight: bold;'>$" . number_format($row['precio'], 2) . "</td>";
                        echo "<td><span class='badge $stockClass'>" . $row['stock'] . " unid.</span></td>";
                        echo "<td style='text-align: right;'>
                                <div style='display: flex; gap: 0.5rem; justify-content: flex-end;'>
                                    <a href='producto_editar.php?id=" . $row['id'] . "' class='btn' style='background: var(--bg-main); color: var(--accent-blue); padding: 0.4rem;' title='Editar'>✏️</a>
                                    <a href='producto_eliminar.php?id=" . $row['id'] . "' class='btn' style='background: var(--bg-main); color: var(--accent-red); padding: 0.4rem;' onclick='return confirm(\"¿Eliminar?\")' title='Eliminar'>🗑️</a>
                                </div>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align: center; padding: 3rem; color: var(--text-muted);'>No se encontraron productos.</td></tr>";
                }
                if (isset($stmt)) $stmt->close();
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>