<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: proveedores.php');
    exit;
}

$error = '';

$stmt = $conn->prepare("SELECT * FROM proveedores WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$prov = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$prov) {
    header('Location: proveedores.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $documento = trim($_POST['documento']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);

    if (empty($nombre)) {
        $error = "La Razón Social/Nombre es obligatorio.";
    } else {
        $stmt = $conn->prepare("UPDATE proveedores SET nombre=?, documento=?, telefono=?, direccion=? WHERE id=?");
        $stmt->bind_param("ssssi", $nombre, $documento, $telefono, $direccion, $id);
        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Proveedor actualizado correctamente.";
            $_SESSION['tipo_mensaje'] = "success";
            header('Location: proveedores.php');
            exit;
        } else {
            $error = "Error al actualizar: " . $conn->error;
        }
        $stmt->close();
    }
}

$titulo = "Editar Proveedor";
include 'includes/header.php';
?>

<div class="container" style="max-width: 800px;">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Editar Proveedor</h1>
            <p style="color: var(--text-muted);">Actualizando datos de: <strong><?= htmlspecialchars($prov['nombre']) ?></strong></p>
        </div>
        <a href="proveedores.php" class="btn btn-secondary">Volver</a>
    </div>

    <div class="card">
        <?php if ($error): ?>
            <div class="alert alert-danger">⚠️ <?= $error ?></div>
        <?php endif; ?>
        
        <form method="post">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group" style="grid-column: span 2;">
                    <label for="nombre">Razón Social / Nombre Comercial *</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($prov['nombre']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="documento">Documento (RUT/NIT/DNI)</label>
                    <input type="text" class="form-control" id="documento" name="documento" value="<?= htmlspecialchars($prov['documento']) ?>">
                </div>

                <div class="form-group">
                    <label for="telefono">Teléfono de Contacto</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" value="<?= htmlspecialchars($prov['telefono']) ?>">
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label for="direccion">Dirección Casa Matriz</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" value="<?= htmlspecialchars($prov['direccion']) ?>">
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 1rem;">
                    Guardar Cambios
                </button>
                <a href="proveedores.php" class="btn btn-secondary" style="flex: 1; justify-content: center; padding: 1rem;">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
