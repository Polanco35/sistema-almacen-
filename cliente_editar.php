<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAutenticacion();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: clientes.php');
    exit;
}

$error = '';

$stmt = $conn->prepare("SELECT * FROM clientes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$cliente = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$cliente) {
    header('Location: clientes.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $documento = trim($_POST['documento']);
    $telefono = trim($_POST['telefono']);
    $email = trim($_POST['email']);
    $direccion = trim($_POST['direccion']);

    if (empty($nombre)) {
        $error = "El Nombre del cliente es obligatorio.";
    } else {
        $stmt = $conn->prepare("UPDATE clientes SET nombre=?, documento=?, telefono=?, email=?, direccion=? WHERE id=?");
        $stmt->bind_param("sssssi", $nombre, $documento, $telefono, $email, $direccion, $id);
        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Cliente actualizado correctamente.";
            $_SESSION['tipo_mensaje'] = "success";
            header('Location: clientes.php');
            exit;
        } else {
            $error = "Error al actualizar: " . $conn->error;
        }
        $stmt->close();
    }
}

$titulo = "Editar Cliente";
include 'includes/header.php';
?>

<div class="container" style="max-width: 800px;">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Editar Cliente</h1>
            <p style="color: var(--text-muted);">Actualizando información de: <strong><?= htmlspecialchars($cliente['nombre']) ?></strong></p>
        </div>
        <a href="clientes.php" class="btn btn-secondary">Volver</a>
    </div>

    <div class="card">
        <?php if ($error): ?>
            <div class="alert alert-danger">
                ⚠️ <?= $error ?>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group" style="grid-column: span 2;">
                    <label for="nombre">Nombre Completo *</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($cliente['nombre']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="documento">Documento (DNI/RUT)</label>
                    <input type="text" class="form-control" id="documento" name="documento" value="<?= htmlspecialchars($cliente['documento']) ?>">
                </div>

                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" value="<?= htmlspecialchars($cliente['telefono']) ?>">
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($cliente['email']) ?>">
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label for="direccion">Dirección Particular</label>
                    <textarea class="form-control" id="direccion" name="direccion" rows="3"><?= htmlspecialchars($cliente['direccion']) ?></textarea>
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 1rem;">
                    Guardar Cambios
                </button>
                <a href="clientes.php" class="btn btn-secondary" style="flex: 1; justify-content: center; padding: 1rem;">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
