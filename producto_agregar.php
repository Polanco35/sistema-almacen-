<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo = trim($_POST['codigo']);
    $nombre = trim($_POST['nombre']);
    $precio = (float)$_POST['precio'];
    $stock = (int)$_POST['stock'];
    $categoria_id = !empty($_POST['categoria_id']) ? (int)$_POST['categoria_id'] : null;
    $marca_id = !empty($_POST['marca_id']) ? (int)$_POST['marca_id'] : null;
    $existente_id = !empty($_POST['existente_id']) ? (int)$_POST['existente_id'] : null;

    if (empty($codigo) || empty($nombre) || $precio < 0 || $stock < 0) {
        $error = "Por favor, complete todos los campos obligatorios con valores válidos.";
    } else {
        if ($existente_id) {
            // Actualizar producto existente
            $stmt = $conn->prepare("UPDATE productos SET nombre = ?, categoria_id = ?, marca_id = ?, precio = ?, stock = ? WHERE id = ?");
            $stmt->bind_param("siidii", $nombre, $categoria_id, $marca_id, $precio, $stock, $existente_id);
            if ($stmt->execute()) {
                $_SESSION['mensaje'] = "Producto actualizado correctamente (vía escáner).";
                $_SESSION['tipo_mensaje'] = "success";
                header('Location: productos.php');
                exit;
            } else {
                $error = "Error al actualizar el producto existente.";
            }
            $stmt->close();
        } else {
            // Insertar nuevo producto
            $check = $conn->prepare("SELECT id FROM productos WHERE codigo = ?");
            $check->bind_param("s", $codigo);
            $check->execute();
            if ($check->get_result()->num_rows > 0) {
                $error = "El código de barras ya está registrado por otro producto.";
            } else {
                $stmt = $conn->prepare("INSERT INTO productos (codigo, nombre, categoria_id, marca_id, precio, stock) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssiidi", $codigo, $nombre, $categoria_id, $marca_id, $precio, $stock);
                if ($stmt->execute()) {
                    $_SESSION['mensaje'] = "Nuevo producto registrado exitosamente.";
                    $_SESSION['tipo_mensaje'] = "success";
                    header('Location: productos.php');
                    exit;
                } else {
                    $error = "Error al registrar el producto.";
                }
                $stmt->close();
            }
            $check->close();
        }
    }
}

$titulo = "Registro de Inventario";
include 'includes/header.php';

$categorias = $conn->query("SELECT id, nombre FROM categorias ORDER BY nombre ASC")->fetch_all(MYSQLI_ASSOC);
$marcas = $conn->query("SELECT id, nombre FROM marcas ORDER BY nombre ASC")->fetch_all(MYSQLI_ASSOC);
?>

<div class="container" style="max-width: 900px;">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">📦 Registro de Inventario</h1>
            <p style="color: var(--text-muted);">Escanee o ingrese manualmente los datos del artículo.</p>
        </div>
        <a href="productos.php" class="btn btn-secondary">Ir al Listado</a>
    </div>

    <div class="card animate-fade-in" style="border-top: 5px solid var(--accent-blue);">
        <?php if ($error): ?>
            <div class="alert alert-danger">
                ⚠️ <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" id="form-producto">
            <!-- Campo oculto para detectar si es actualización -->
            <input type="hidden" name="existente_id" id="existente_id" value="">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <!-- SECCIÓN DE CÓDIGO (DESTACADA) -->
                <div class="form-group" style="grid-column: span 2; background: #f8fafc; padding: 1.5rem; border-radius: 12px; border: 2px dashed var(--border);">
                    <label for="codigo" style="font-size: 1rem; color: var(--accent-blue); display: flex; align-items: center; gap: 8px;">
                        🔍 Escanear o ingresar código de barras
                    </label>
                    <div style="position: relative;">
                        <input type="text" 
                               class="form-control" 
                               id="codigo" 
                               name="codigo" 
                               placeholder="Pase el escáner o escriba el código..." 
                               style="font-size: 1.5rem; font-weight: 800; padding: 1rem 1rem 1rem 3.5rem; border-color: var(--accent-blue);"
                               required 
                               autofocus
                               autocomplete="off">
                        <span style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); font-size: 1.5rem;">📟</span>
                    </div>
                    <p id="status-codigo" style="margin-top: 0.5rem; font-size: 0.85rem; color: var(--text-muted);">
                        Listo para escanear...
                    </p>
                </div>

                <!-- SECCIÓN DE DATOS -->
                <div class="form-group" style="grid-column: span 2;">
                    <label for="nombre">Nombre del Producto</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre descriptivo del artículo" required>
                </div>

                <div class="form-group">
                    <label for="precio">Precio de Venta</label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); font-weight: 700; color: var(--accent-green);">$</span>
                        <input type="number" step="0.01" class="form-control" id="precio" name="precio" style="padding-left: 2.5rem;" placeholder="0.00" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="stock">Stock Actual</label>
                    <input type="number" class="form-control" id="stock" name="stock" placeholder="Cantidad disponible" required>
                </div>

                <div class="form-group">
                    <label for="categoria_id">Categoría</label>
                    <select class="form-control" id="categoria_id" name="categoria_id">
                        <option value="">-- Sin categoría --</option>
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="marca_id">Marca</label>
                    <select class="form-control" id="marca_id" name="marca_id">
                        <option value="">-- Sin marca --</option>
                        <?php foreach ($marcas as $m): ?>
                            <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div style="margin-top: 3rem; display: flex; gap: 1rem;">
                <button type="submit" id="btn-submit" class="btn btn-primary" style="flex: 2; justify-content: center; padding: 1.2rem; font-size: 1.1rem;">
                    💾 GUARDAR PRODUCTO
                </button>
                <button type="button" onclick="limpiarFormulario()" class="btn btn-secondary" style="flex: 1; justify-content: center;">
                    Limpiar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const inputCodigo = document.getElementById('codigo');
    const inputNombre = document.getElementById('nombre');
    const inputPrecio = document.getElementById('precio');
    const inputStock = document.getElementById('stock');
    const inputCategoria = document.getElementById('categoria_id');
    const inputMarca = document.getElementById('marca_id');
    const inputExistenteId = document.getElementById('existente_id');
    const statusCodigo = document.getElementById('status-codigo');
    const btnSubmit = document.getElementById('btn-submit');

    // Detectar fin de escaneo (Tecla Enter)
    inputCodigo.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            buscarProductoExistente(this.value);
        }
    });

    // También buscar al perder el foco si hay contenido
    inputCodigo.addEventListener('blur', function() {
        if (this.value.trim() !== '') {
            buscarProductoExistente(this.value);
        }
    });

    function buscarProductoExistente(codigo) {
        if (!codigo) return;

        statusCodigo.innerHTML = '⌛ Buscando...';
        
        fetch(`get_producto_ajax.php?codigo=${encodeURIComponent(codigo)}`)
            .then(res => res.json())
            .then(data => {
                if (data) {
                    // Producto existe: Autocompletar
                    inputExistenteId.value = data.id;
                    inputNombre.value = data.nombre;
                    inputPrecio.value = data.precio;
                    inputStock.value = data.stock;
                    inputCategoria.value = data.categoria_id || '';
                    inputMarca.value = data.marca_id || '';
                    
                    statusCodigo.innerHTML = '✅ <strong style="color:var(--accent-green)">Producto encontrado.</strong> Puede actualizar los datos.';
                    btnSubmit.innerHTML = '🔄 ACTUALIZAR STOCK / DATOS';
                    btnSubmit.style.background = 'var(--accent-green)';
                    
                    // Poner foco en el stock para actualización rápida
                    inputStock.focus();
                    inputStock.select();
                } else {
                    // Producto nuevo
                    if (inputExistenteId.value !== '') {
                        const currentCode = inputCodigo.value;
                        limpiarFormulario();
                        inputCodigo.value = currentCode;
                    }
                    statusCodigo.innerHTML = '✨ <strong style="color:var(--accent-blue)">Producto nuevo.</strong> Ingrese la información faltante.';
                    btnSubmit.innerHTML = '💾 GUARDAR NUEVO PRODUCTO';
                    btnSubmit.style.background = 'var(--accent-blue)';
                    inputNombre.focus();
                }
            })
            .catch(err => {
                console.error(err);
                statusCodigo.innerHTML = '❌ Error al buscar producto.';
            });
    }

    function limpiarFormulario() {
        inputExistenteId.value = '';
        inputNombre.value = '';
        inputPrecio.value = '';
        inputStock.value = '';
        inputCategoria.value = '';
        inputMarca.value = '';
        inputCodigo.value = '';
        statusCodigo.innerHTML = 'Listo para escanear...';
        btnSubmit.innerHTML = '💾 GUARDAR PRODUCTO';
        btnSubmit.style.background = 'var(--accent-blue)';
        inputCodigo.focus();
    }
</script>

<?php include 'includes/header.php'; ?>