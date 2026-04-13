<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin(); // Solo administradores pueden editar productos

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: productos.php');
    exit;
}

// Obtener datos del producto
$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$producto = $result->fetch_assoc();
$stmt->close();

if (!$producto) {
    $_SESSION['mensaje'] = "Producto no encontrado.";
    $_SESSION['tipo_mensaje'] = "danger";
    header('Location: productos.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo = trim($_POST['codigo']);
    $nombre = trim($_POST['nombre']);
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $categoria_id = !empty($_POST['categoria_id']) ? (int)$_POST['categoria_id'] : null;
    $marca_id = !empty($_POST['marca_id']) ? (int)$_POST['marca_id'] : null;

    if (empty($codigo) || empty($nombre) || $precio <= 0 || $stock < 0) {
        $error = "Todos los campos son obligatorios y deben tener valores válidos.";
    } else {
        // Verificar si el nuevo código ya existe en otro producto
        $check = $conn->prepare("SELECT id FROM productos WHERE codigo = ? AND id != ?");
        $check->bind_param("si", $codigo, $id);
        $check->execute();
        $result = $check->get_result();
        
        if ($result->num_rows > 0) {
            $error = "El código ya está siendo utilizado por otro producto.";
        } else {
            $stmt = $conn->prepare("UPDATE productos SET codigo = ?, nombre = ?, categoria_id = ?, marca_id = ?, precio = ?, stock = ? WHERE id = ?");
            $stmt->bind_param("ssiidii", $codigo, $nombre, $categoria_id, $marca_id, $precio, $stock, $id);
            if ($stmt->execute()) {
                $_SESSION['mensaje'] = "Producto actualizado correctamente.";
                $_SESSION['tipo_mensaje'] = "success";
                header('Location: productos.php');
                exit;
            } else {
                $error = "Error al actualizar producto.";
            }
            $stmt->close();
        }
        $check->close();
    }
}

$titulo = "Editar Producto";
include 'includes/header.php';

// Obtener categorías y marcas
$categorias = $conn->query("SELECT id, nombre FROM categorias ORDER BY nombre ASC")->fetch_all(MYSQLI_ASSOC);
$marcas = $conn->query("SELECT id, nombre FROM marcas ORDER BY nombre ASC")->fetch_all(MYSQLI_ASSOC);
?>

<div class="container">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Editar Producto</h1>
            <p style="color: var(--text-muted);">Actualizando información de: <strong style="color: var(--text-main);"><?= htmlspecialchars($producto['nombre']) ?></strong></p>
        </div>
        <a href="productos.php" class="btn btn-secondary">Volver al Inventario</a>
    </div>

    <div class="card" style="max-width: 900px; margin: 0 auto;">
        <?php if ($error): ?>
            <div class="alert alert-danger" style="margin-bottom: 2rem;">
                ⚠️ <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <!-- Información Básica -->
                <div class="form-group" style="grid-column: span 2; border-bottom: 1px solid var(--border); padding-bottom: 1rem; margin-bottom: 1rem;">
                    <h3 style="font-size: 1.1rem; font-weight: 700;">Información General</h3>
                </div>

                <div class="form-group">
                    <label>Código de Barras / SKU</label>
                    <input type="text" class="form-control" name="codigo" value="<?= htmlspecialchars($producto['codigo']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Nombre del Producto</label>
                    <input type="text" class="form-control" name="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
                </div>

                <!-- Clasificación -->
                <div class="form-group">
                    <label>Categoría</label>
                    <select class="form-control" name="categoria_id">
                        <option value="">-- Sin categoría --</option>
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $producto['categoria_id'] == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Marca / Fabricante</label>
                    <select class="form-control" name="marca_id">
                        <option value="">-- Sin marca --</option>
                        <?php foreach ($marcas as $m): ?>
                            <option value="<?= $m['id'] ?>" <?= $producto['marca_id'] == $m['id'] ? 'selected' : '' ?>><?= htmlspecialchars($m['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Inventario -->
                <div class="form-group" style="grid-column: span 2; border-bottom: 1px solid var(--border); padding-bottom: 1rem; margin-bottom: 1rem; margin-top: 1rem;">
                    <h3 style="font-size: 1.1rem; font-weight: 700;">Valores de Inventario</h3>
                </div>

                <div class="form-group">
                    <label>Precio de Venta</label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 1rem; top: 1rem; font-weight: 700; color: var(--accent-green);">$</span>
                        <input type="number" step="0.01" class="form-control" style="padding-left: 2rem;" name="precio" value="<?= htmlspecialchars($producto['precio']) ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Stock Actual</label>
                    <input type="number" class="form-control" name="stock" value="<?= htmlspecialchars($producto['stock']) ?>" required>
                </div>
            </div>

            <div style="margin-top: 3rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 1.2rem; font-size: 1rem;">
                    GUARDAR CAMBIOS
                </button>
                <a href="productos.php" class="btn btn-secondary" style="flex: 1; justify-content: center; padding: 1.2rem; font-size: 1rem;">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>