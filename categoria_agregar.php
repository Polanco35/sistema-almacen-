<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    if (empty($nombre)) {
        $error = "El nombre es obligatorio.";
    } else {
        $stmt = $conn->prepare("INSERT INTO categorias (nombre) VALUES (?)");
        $stmt->bind_param("s", $nombre);
        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Categoría agregada correctamente.";
            $_SESSION['tipo_mensaje'] = "success";
            header('Location: categorias.php');
            exit;
        } else {
            $error = "Error al agregar: " . $conn->error;
        }
        $stmt->close();
    }
}

$titulo = "Nueva Categoría";
include 'includes/header.php';
?>

<div class="container" style="max-width: 600px;">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Nueva Categoría</h1>
            <p style="color: var(--text-muted);">Defina un nuevo grupo para sus productos.</p>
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
                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej: Bebidas, Herramientas, etc." required autofocus>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 1rem;">
                    Guardar Categoría
                </button>
                <a href="categorias.php" class="btn btn-secondary" style="flex: 1; justify-content: center; padding: 1rem;">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
