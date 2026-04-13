<?php
session_start();
require_once 'conexion.php';

// Si ya está autenticado, redirigir a index
if (isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = "Por favor ingrese usuario y contraseña.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password, rol FROM usuarios WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['usuario_nombre'] = $user['username'];
                $_SESSION['usuario_rol'] = $user['rol'];
                
                if ($user['rol'] === 'admin') {
                    header('Location: index.php');
                } else {
                    header('Location: caja.php');
                }
                exit;
            } else {
                $error = "Contraseña incorrecta.";
            }
        } else {
            $error = "Usuario no encontrado.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Mi Almacén</title>
    <link rel="stylesheet" href="css/estilo_puro.css">
    <style>
        body {
            background-color: var(--sidebar-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-container {
            width: 100%;
            max-width: 400px;
        }
        .login-card {
            background: white;
            padding: 3rem 2rem;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        .login-logo {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }
        .login-header h2 {
            margin-bottom: 0.5rem;
            color: var(--sidebar-bg);
            font-weight: 800;
        }
        .login-header p {
            color: var(--text-muted);
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }
        .error-msg {
            background: #fff5f5;
            color: #c53030;
            padding: 0.8rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
            border: 1px solid #feb2b2;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-card">
            <span class="login-logo">📦</span>
            <div class="login-header">
                <h2>Mi Almacén</h2>
                <p>Ingrese sus credenciales para continuar</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="error-msg">
                    ⚠️ <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="login.php" style="text-align: left;">
                <div class="form-group">
                    <label for="username">Nombre de Usuario</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Usuario" required autofocus>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 1rem; margin-top: 1rem; font-size: 1.1rem;">
                    Entrar al Sistema
                </button>
            </form>

            <div style="margin-top: 2.5rem; color: var(--text-muted); font-size: 0.8rem;">
                &copy; <?= date('Y') ?> Mi Almacén POS. Totalmente Offline.
            </div>
        </div>
    </div>

</body>
</html>