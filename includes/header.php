<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Roles and user info
$rol = $_SESSION['usuario_rol'] ?? 'vendedor';
$nombre = $_SESSION['usuario_nombre'] ?? 'Invitado';
$inicial = strtoupper(substr($nombre, 0, 1));
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo ?? 'Sistema de Almacén'; ?></title>
    <!-- Estilo Puro V2 - Navbar Superior Fija -->
    <link rel="stylesheet" href="css/estilo_puro.css">
</head>

<body>
    <?php if (isset($_SESSION['usuario_id'])): ?>
    <!-- Navbar Superior Fija -->
    <header class="navbar">
        <a href="index.php" class="navbar-brand">
            <?php 
            $logo_path = 'uploads/logo_corporativo.png';
            if (file_exists($logo_path)): 
            ?>
                <img src="<?= $logo_path ?>?v=<?= filemtime($logo_path) ?>" alt="Logo" class="navbar-logo">
            <?php else: ?>
                <span>📦</span> Mi Almacén
            <?php endif; ?>
        </a>

        <nav>
            <ul class="navbar-nav">
                <?php if ($rol == 'admin'): ?>
                <li class="nav-item">
                    <a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Dashboard</a>
                </li>
                <?php endif; ?>
                
                <li class="nav-item">
                    <a href="caja.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'caja.php' ? 'active' : '' ?>">Venta (POS)</a>
                </li>

                <li class="nav-item">
                    <a href="clientes.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'clientes.php' ? 'active' : '' ?>">Clientes</a>
                </li>

                <?php if ($rol == 'admin'): ?>
                <li class="nav-item">
                    <a href="#" class="nav-link <?= in_array(basename($_SERVER['PHP_SELF']), ['productos.php', 'categorias.php', 'marcas.php', 'proveedores.php']) ? 'active' : '' ?>">Inventario ▾</a>
                    <ul class="dropdown-menu">
                        <li><a href="productos.php">Productos</a></li>
                        <li><a href="categorias.php">Categorías</a></li>
                        <li><a href="marcas.php">Marcas</a></li>
                        <li><a href="proveedores.php">Proveedores</a></li>
                        <li><a href="compras.php">Entradas / Compras</a></li>
                    </ul>
                </li>
                
                <li class="nav-item">
                    <a href="#" class="nav-link <?= in_array(basename($_SERVER['PHP_SELF']), ['reportes.php', 'usuario.php', 'cobranzas.php']) ? 'active' : '' ?>">Gestión ▾</a>
                    <ul class="dropdown-menu">
                        <li><a href="reportes.php">Reportes de Venta</a></li>
                        <li><a href="cobranzas.php">Cuentas por Cobrar</a></li>
                        <li><a href="usuario.php">Usuarios del Sistema</a></li>
                        <li><a href="configuracion.php">Imagen Corporativa</a></li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>
        </nav>

        <div style="display: flex; align-items: center; gap: 15px;">
            <div style="text-align: right; line-height: 1.2;">
                <div style="font-weight: 700; font-size: 0.9rem;"><?= htmlspecialchars($nombre) ?></div>
                <div style="font-size: 0.7rem; color: rgba(255,255,255,0.6); text-transform: uppercase;"><?= ucfirst($rol) ?></div>
            </div>
            <a href="logout.php" class="btn btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Cerrar</a>
        </div>

        <script>
        // Cargar logo desde localStorage si existe (identidad corporativa persistente)
        document.addEventListener('DOMContentLoaded', () => {
            const logoGuardado = localStorage.getItem('logo_almacen');
            if (logoGuardado) {
                const brandLink = document.querySelector('.navbar-brand');
                if (brandLink) {
                    brandLink.innerHTML = `<img src="${logoGuardado}" alt="Logo Almacén" class="navbar-logo">`;
                }
            }
        });
        </script>
    </header>

    <main class="main-content">
        <!-- Global Alerts -->
        <div id="global-alerts" class="container">
            <?php
            if (isset($_SESSION['mensaje'])) {
                $tipo = $_SESSION['tipo_mensaje'] ?? 'info';
                $alert_class = 'alert-success';
                if ($tipo == 'danger') $alert_class = 'alert-danger';
                if ($tipo == 'warning') $alert_class = 'alert-danger'; // Simplificado para pure CSS

                echo '<div class="alert ' . $alert_class . '">';
                echo '<span>' . ($tipo == 'success' ? '✅' : '⚠️') . '</span>';
                echo '<div>' . $_SESSION['mensaje'] . '</div>';
                echo '</div>';
                unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']);
            }
            ?>
        </div>
    <?php else: ?>
    <!-- Layout para invitados o login (centrado) -->
    <main style="display: flex; align-items: center; justify-content: center; min-height: 100vh; background: var(--nav-bg);">
    <?php endif; ?>