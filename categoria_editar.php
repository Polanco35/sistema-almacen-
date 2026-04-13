<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: categorias.php');
    exit;
}

$error = '';
$stmt = $conn->prepare("SELECT * FROM categorias WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$categoria = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$categoria) {
    header('Location: categorias.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    if (empty($nombre)) {
        $error = "El nombre es obligatorio.";
    } else {
        $stmt = $conn->prepare("UPDATE categorias SET nombre = ? WHERE id = ?");
        $stmt->bind_param("si", $nombre, $id);
        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Categoría actualizada correctamente.";
            $_SESSION['tipo_mensaje'] = "success";
            header('Location: categorias.php');
            exit;
        } else {
            $error = "Error al actualizar: " . $conn->error;
        }
        $stmt->close();
    }
}

$titulo = "Editar Categoría";
include 'includes/header.php';
?>

<div class="container" style="max-width: 600px;">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Editar Categoría</h1>
            <p style="color: var(--text-muted);">Actualizando: <strong><?= htmlspecialchars($categoria['nombre']) ?></strong></p>
        </div>
        <a href="categorias.php" class="btn btn-secondary">Volver</a>
    </div>

    <div class="card">
        <?php if ($error): ?>
            <div class="alert alert-danger">⚠️ <?= $error ?></div>
        <?php endif; ?>
        
        <form method="post">
            <div class="form-group">
                <label for="nombre">Nombre de la Categoría</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($categoria['nombre']) ?>" required autofocus>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 1rem;">
                    Guardar Cambios
                </button>
                <a href="categorias.php" class="btn btn-secondary" style="flex: 1; justify-content: center; padding: 1rem;">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
