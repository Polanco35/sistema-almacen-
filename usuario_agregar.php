<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $rol = $_POST['rol'];

    // Validaciones básicas
    if (empty($username) || empty($password) || empty($rol)) {
        $error = "Todos los campos son obligatorios.";
    } elseif (!in_array($rol, ['admin', 'cajero'])) {
        $error = "Rol no válido.";
    } else {
        // Verificar si el usuario ya existe
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $error = "El nombre de usuario ya existe.";
        } else {
            // Hashear contraseña
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuarios (username, password, rol) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed_password, $rol);
            if ($stmt->execute()) {
                $_SESSION['mensaje'] = "Usuario creado correctamente.";
                $_SESSION['tipo_mensaje'] = "success";
                header('Location: usuario.php');
                exit;
            } else {
                $error = "Error al crear usuario.";
            }
            $stmt->close();
        }
    }
}

$titulo = "Agregar Usuario";
include 'includes/header.php';
?>

<div class="container">
    <div style="max-width: 600px; margin: 4rem auto;">
        <div class="card">
            <h2 style="font-weight: 800; margin-bottom: 0.5rem;">👤 Nuevo Usuario</h2>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">Asigne credenciales y permisos de acceso.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
                    ⚠️ <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label>Nombre de Usuario / Login</label>
                    <input type="text" class="form-control" name="username" placeholder="ej: jsmith" required autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label>Contraseña de Acceso</label>
                    <input type="password" class="form-control" name="password" placeholder="Mínimo 6 caracteres" required>
                </div>
                
                <div class="form-group">
                    <label>Perfil de Usuario</label>
                    <select class="form-control" name="rol" required>
                        <option value="" disabled selected>Seleccione un perfil...</option>
                        <option value="admin">Administrador (Control Total)</option>
                        <option value="cajero">Cajero / Operador (POS & Ventas)</option>
                    </select>
                </div>
                
                <div style="display: flex; gap: 1rem; margin-top: 2.5rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 1rem;">
                        CREAR USUARIO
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