<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAutenticacion();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $documento = trim($_POST['documento']);
    $telefono = trim($_POST['telefono']);
    $email = trim($_POST['email']);
    $direccion = trim($_POST['direccion']);

    if (empty($nombre)) {
        $error = "El Nombre del cliente es obligatorio.";
    } else {
        $stmt = $conn->prepare("INSERT INTO clientes (nombre, documento, telefono, email, direccion) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nombre, $documento, $telefono, $email, $direccion);
        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Cliente registrado correctamente.";
            $_SESSION['tipo_mensaje'] = "success";
            header('Location: clientes.php');
            exit;
        } else {
            $error = "Error al crear cliente: " . $conn->error;
        }
        $stmt->close();
    }
}

$titulo = "Agregar Cliente";
include 'includes/header.php';
?>

<div class="container" style="max-width: 800px;">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Nuevo Cliente</h1>
            <p style="color: var(--text-muted);">Registre un nuevo cliente para gestionar sus transacciones.</p>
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
                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre y Apellido" required autofocus>
                </div>

                <div class="form-group">
                    <label for="documento">Documento (DNI/RUT)</label>
                    <input type="text" class="form-control" id="documento" name="documento" placeholder="ID del cliente">
                </div>

                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" placeholder="+56 9 ...">
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="cliente@correo.com">
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label for="direccion">Dirección Particular</label>
                    <textarea class="form-control" id="direccion" name="direccion" placeholder="Calle, Número, Ciudad..." rows="3"></textarea>
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 1rem;">
                    Registrar Cliente
                </button>
                <a href="clientes.php" class="btn btn-secondary" style="flex: 1; justify-content: center; padding: 1rem;">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
