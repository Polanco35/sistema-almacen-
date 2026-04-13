<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $documento = trim($_POST['documento']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);

    if (empty($nombre)) {
        $error = "La Razón Social/Nombre es obligatorio.";
    } else {
        $stmt = $conn->prepare("INSERT INTO proveedores (nombre, documento, telefono, direccion) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $documento, $telefono, $direccion);
        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Proveedor creado correctamente.";
            $_SESSION['tipo_mensaje'] = "success";
            header('Location: proveedores.php');
            exit;
        } else {
            $error = "Error al crear proveedor: " . $conn->error;
        }
        $stmt->close();
    }
}

$titulo = "Agregar Proveedor";
include 'includes/header.php';
?>

<div class="container" style="max-width: 800px;">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Nuevo Proveedor</h1>
            <p style="color: var(--text-muted);">Registre un nuevo socio comercial para gestionar el abastecimiento.</p>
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
                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre de la empresa" required autofocus>
                </div>

                <div class="form-group">
                    <label for="documento">Documento (RUT/NIT/DNI)</label>
                    <input type="text" class="form-control" id="documento" name="documento" placeholder="Identificación fiscal">
                </div>

                <div class="form-group">
                    <label for="telefono">Teléfono de Contacto</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" placeholder="+56 ...">
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label for="direccion">Dirección Casa Matriz</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" placeholder="Ciudad, Calle, Nº">
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 1rem;">
                    Registrar Proveedor
                </button>
                <a href="proveedores.php" class="btn btn-secondary" style="flex: 1; justify-content: center; padding: 1rem;">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
