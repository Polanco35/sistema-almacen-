<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin(); // Solo administradores pueden acceder

$titulo = "Mantenedor de Usuarios";
include 'includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Gestión de Usuarios</h1>
            <p style="color: var(--text-muted);">Control de acceso y perfiles del sistema.</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="usuario_agregar.php" class="btn btn-primary">➕ Nuevo Usuario</a>
        </div>
    </div>

    <!-- Tabla de Usuarios -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; font-weight: 700;">Usuarios Registrados</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre de Usuario</th>
                        <th>Rol / Permisos</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT id, username, rol FROM usuarios ORDER BY id DESC";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $role_badge = $row['rol'] === 'admin' 
                            ? '<span class="badge" style="background:#eff6ff; color:#1e40af; border:1px solid #bfdbfe;">🛡️ Administrador</span>'
                            : '<span class="badge" style="background:#f8f9fa; color:var(--text-main); border:1px solid var(--border);">👤 Cajero</span>';

                        echo "<tr>";
                        echo "<td><span style='font-weight:700; color:var(--text-muted);'>#{$row['id']}</span></td>";
                        echo "<td>
                                <div style='display:flex; align-items:center; gap:0.8rem;'>
                                    <div style='width:32px; height:32px; background:#eee; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:0.9rem;'>👤</div>
                                    <div style='font-weight:700;'>" . htmlspecialchars($row['username']) . "</div>
                                </div>
                              </td>";
                        echo "<td>" . $role_badge . "</td>";
                        echo "<td style='text-align: right;'>
                            <div style='display:flex; gap:0.5rem; justify-content:flex-end;'>
                                <a href='usuario_editar.php?id=" . $row['id'] . "' class='btn btn-secondary' style='padding:0.4rem 0.8rem; font-size:0.8rem;'>Editar</a>
                                <a href='usuario_eliminar.php?id=" . $row['id'] . "' class='btn' style='color:var(--accent-red);' onclick='return confirm(\"¿Eliminar usuario?\")'>🗑️</a>
                            </div>
                        </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center; padding:3rem; color:var(--text-muted);'>No hay usuarios registrados.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>