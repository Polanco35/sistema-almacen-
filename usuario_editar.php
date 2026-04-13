<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: usuario.php');
    exit;
}

// Obtener datos actuales del usuario
$stmt = $conn->prepare("SELECT id, username, rol FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
$stmt->close();

if (!$usuario) {
    $_SESSION['mensaje'] = "Usuario no encontrado.";
    $_SESSION['tipo_mensaje'] = "danger";
    header('Location: usuario.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password']; // Opcional
    $rol = $_POST['rol'];

    // Validaciones
    if (empty($username) || empty($rol)) {
        $error = "El nombre de usuario y el rol son obligatorios.";
    } elseif (!in_array($rol, ['admin', 'cajero'])) {
        $error = "Rol no válido.";
    } else {
        // Verificar si el nombre de usuario ya existe en otro registro
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE username = ? AND id != ?");
        $stmt->bind_param("si", $username, $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $error = "El nombre de usuario ya está en uso.";
        } else {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE usuarios SET username = ?, password = ?, rol = ? WHERE id = ?");
                $stmt->bind_param("sssi", $username, $hashed_password, $rol, $id);
            } else {
                $stmt = $conn->prepare("UPDATE usuarios SET username = ?, rol = ? WHERE id = ?");
                $stmt->bind_param("ssi", $username, $rol, $id);
            }

            if ($stmt->execute()) {
                $_SESSION['mensaje'] = "Usuario actualizado correctamente.";
                $_SESSION['tipo_mensaje'] = "success";
                header('Location: usuario.php');
                exit;
            } else {
                $error = "Error al actualizar.";
            }
            $stmt->close();
        }
    }
}

$titulo = "Editar Usuario";
include 'includes/header.php';
?>

<div class="container">
    <div style="max-width: 600px; margin: 4rem auto;">
        <div class="card">
            <h2 style="font-weight: 800; margin-bottom: 0.5rem;">⚙️ Editar Usuario</h2>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">Modifique las credenciales o el nivel de acceso.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
                    ⚠️ <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label>Nombre de Usuario</label>
                    <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($usuario['username']) ?>" required autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label>Nueva Contraseña (Opcional)</label>
                    <input type="password" class="form-control" name="password" placeholder="Dejar en blanco para mantener la actual">
                    <small style="color: var(--text-muted); margin-top: 0.5rem; display: block;">Solo complete si desea resetear la clave.</small>
                </div>
                
                <div class="form-group">
                    <label>Perfil de Usuario</label>
                    <select class="form-control" name="rol" required>
                        <option value="admin" <?= $usuario['rol'] == 'admin' ? 'selected' : '' ?>>Administrador (Control Total)</option>
                        <option value="cajero" <?= $usuario['rol'] == 'cajero' ? 'selected' : '' ?>>Cajero / Operador</option>
                    </select>
                </div>
                
                <div style="display: flex; gap: 1rem; margin-top: 2.5rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 1rem;">
                        GUARDAR CAMBIOS
                    </button>
                    <a href="usuario.php" class="btn btn-secondary" style="flex: 1; justify-content: center; padding: 1rem;">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>