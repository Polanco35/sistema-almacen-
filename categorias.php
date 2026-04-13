<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

$titulo = "Mantenedor de Categorías";
include 'includes/header.php';
?>

<div class="container" style="max-width: 900px;">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Gestión de Categorías</h1>
            <p style="color: var(--text-muted);">Organice sus productos en grupos lógicos para un mejor control.</p>
        </div>
        <a href="categoria_agregar.php" class="btn btn-primary">
            <span>➕</span> Nueva Categoría
        </a>
    </div>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Nombre de la Categoría</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT id, nombre FROM categorias ORDER BY nombre ASC";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td><span style='color: var(--text-muted); font-size: 0.8rem;'>#" . $row['id'] . "</span></td>";
                        echo "<td><div style='font-weight: 700;'>" . htmlspecialchars($row['nombre']) . "</div></td>";
                        echo "<td style='text-align: right;'>
                            <div style='display: flex; gap: 0.5rem; justify-content: flex-end;'>
                                <a href='categoria_editar.php?id=" . $row['id'] . "' class='btn' style='background: #f1f2f6; padding: 0.4rem;' title='Editar'>✏️</a>
                                <a href='categoria_eliminar.php?id=" . $row['id'] . "' class='btn' style='background: #f1f2f6; padding: 0.4rem; color: var(--accent-red);' onclick='return confirm(\"¿Eliminar?\")' title='Eliminar'>🗑️</a>
                            </div>
                        </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' style='text-align: center; padding: 3rem; color: var(--text-muted);'>No hay categorías registradas.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
