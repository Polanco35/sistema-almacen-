<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

if (!isset($_SESSION['compra_carrito'])) {
    $_SESSION['compra_carrito'] = [];
}

// Procesar acciones internas (agregar/quitar items)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion'])) {
    if ($_POST['accion'] == 'agregar') {
        $producto_id = (int)$_POST['producto_id'];
        $cantidad = (int)$_POST['cantidad'];
        $precio_costo = (float)$_POST['precio_costo'];
        
        if ($producto_id > 0 && $cantidad > 0 && $precio_costo >= 0) {
            $prod = $conn->query("SELECT nombre, codigo FROM productos WHERE id = $producto_id")->fetch_assoc();
            if ($prod) {
                $_SESSION['compra_carrito'][] = [
                    'id' => $producto_id,
                    'nombre' => $prod['nombre'],
                    'codigo' => $prod['codigo'],
                    'cantidad' => $cantidad,
                    'precio_costo' => $precio_costo
                ];
                $_SESSION['mensaje'] = "Producto agregado a la lista.";
                $_SESSION['tipo_mensaje'] = "success";
            }
        }
    } elseif ($_POST['accion'] == 'quitar') {
        $index = (int)$_POST['index'];
        if (isset($_SESSION['compra_carrito'][$index])) {
            unset($_SESSION['compra_carrito'][$index]);
            $_SESSION['compra_carrito'] = array_values($_SESSION['compra_carrito']); // reindex
        }
    }
    header('Location: nueva_compra.php');
    exit;
}

$proveedores = $conn->query("SELECT id, nombre, documento FROM proveedores ORDER BY nombre ASC")->fetch_all(MYSQLI_ASSOC);
$productos = $conn->query("SELECT id, nombre, codigo FROM productos ORDER BY nombre ASC")->fetch_all(MYSQLI_ASSOC);

$titulo = "Ingreso de Mercadería";
include 'includes/header.php';
?>

<div class="container">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Nueva Compra</h1>
            <p style="color: var(--text-muted);">Registro de ingreso de productos al inventario.</p>
        </div>
        <a href="compras.php" class="btn btn-secondary">Historial</a>
    </div>

    <div style="display: grid; grid-template-columns: 350px 1fr; gap: 2rem;">
        <!-- Panel Izquierdo: Agregar Productos -->
        <aside>
            <div class="card" style="position: sticky; top: 90px;">
                <h3 style="margin-bottom: 1.5rem; font-weight: 700;">Añadir Ítem</h3>
                <form method="POST">
                    <input type="hidden" name="accion" value="agregar">
                    
                    <div class="form-group">
                        <label>Producto</label>
                        <select name="producto_id" class="form-control" required>
                            <option value="" disabled selected>Seleccione...</option>
                            <?php foreach($productos as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?> (<?= $p['codigo'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>Cantidad</label>
                            <input type="number" name="cantidad" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="form-group">
                            <label>Costo Unit.</label>
                            <input type="number" name="precio_costo" class="form-control" step="0.01" min="0" placeholder="0.00" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem; padding: 1rem;">
                        Añadir a la lista
                    </button>
                </form>
            </div>
        </aside>

        <!-- Panel Derecho: Detalle y Finalización -->
        <main>
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 style="font-weight: 700;">Resumen de Compra</h3>
                    <span class="badge badge-success"><?= count($_SESSION['compra_carrito']) ?> ítems</span>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th style="text-align: center;">Cant.</th>
                                <th>Costo Unit.</th>
                                <th>Subtotal</th>
                                <th style="text-align: right;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total_compra = 0;
                            if (empty($_SESSION['compra_carrito'])): ?>
                                <tr><td colspan="5" style="text-align: center; padding: 3rem; color: var(--text-muted);">No hay productos en la lista.</td></tr>
                            <?php else: 
                                foreach ($_SESSION['compra_carrito'] as $index => $item): 
                                    $subtotal = $item['cantidad'] * $item['precio_costo'];
                                    $total_compra += $subtotal;
                            ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 700;"><?= htmlspecialchars($item['nombre']) ?></div>
                                        <small style="color: var(--text-muted);">Cód: <?= $item['codigo'] ?></small>
                                    </td>
                                    <td style="text-align: center;"><span class="badge" style="background: #eee;"><?= $item['cantidad'] ?></span></td>
                                    <td>$<?= number_format($item['precio_costo'], 2) ?></td>
                                    <td style="font-weight: 800; color: var(--accent-green);">$<?= number_format($subtotal, 2) ?></td>
                                    <td style="text-align: right;">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="index" value="<?= $index ?>">
                                            <input type="hidden" name="accion" value="quitar">
                                            <button type="submit" class="btn" style="color: var(--accent-red); padding: 0.2rem;">🗑️</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php 
                                endforeach; 
                            endif; 
                            ?>
                        </tbody>
                    </table>
                </div>

                <?php if (!empty($_SESSION['compra_carrito'])): ?>
                <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid var(--border);">
                    <form method="POST" action="procesar_compra.php">
                        <div style="display: grid; grid-template-columns: 1fr 1fr 200px; gap: 1.5rem; align-items: flex-end;">
                            <div class="form-group">
                                <label>Proveedor</label>
                                <select name="proveedor_id" class="form-control" required>
                                    <option value="" disabled selected>Seleccione proveedor...</option>
                                    <?php foreach($proveedores as $prov): ?>
                                        <option value="<?= $prov['id'] ?>"><?= htmlspecialchars($prov['nombre']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>N° Comprobante (Factura/Boleta)</label>
                                <input type="text" name="comprobante" class="form-control" placeholder="Ej: F-12345">
                            </div>
                            <div style="text-align: right;">
                                <small style="color: var(--text-muted); display: block; font-weight: 700;">TOTAL COMPRA</small>
                                <div style="font-size: 1.8rem; font-weight: 900; color: var(--accent-green);">$<?= number_format($total_compra, 2) ?></div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem; padding: 1.2rem; font-size: 1.1rem; justify-content: center;" onclick="return confirm('¿Confirmar registro?')">
                            📦 FINALIZAR E INGRESAR STOCK
                        </button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
