<?php
$carrito = $_SESSION['carrito'] ?? [];
?>
<div class="cart-items-container" style="flex: 1; overflow-y: auto;">
    <?php if (empty($carrito)): ?>
        <div style="text-align: center; padding: 5rem 1rem; color: var(--text-muted);">
            <div style="font-size: 4rem; margin-bottom: 1.5rem; opacity: 0.2;">🛒</div>
            <p style="font-weight: 800; font-size: 1.2rem;">El carrito está esperando...</p>
            <p>Escanee un producto para comenzar la venta.</p>
        </div>
    <?php else: ?>
        <div class="table-container" style="border: none;">
            <table>
                <thead>
                    <tr>
                        <th style="background: var(--bg-main); color: var(--nav-bg); border-bottom: 2px solid var(--border);">Producto</th>
                        <th style="background: var(--bg-main); color: var(--nav-bg); border-bottom: 2px solid var(--border); text-align: center;">Cant.</th>
                        <th style="background: var(--bg-main); color: var(--nav-bg); border-bottom: 2px solid var(--border); text-align: right;">Precio</th>
                        <th style="background: var(--bg-main); color: var(--nav-bg); border-bottom: 2px solid var(--border); text-align: right;">Subtotal</th>
                        <th style="background: var(--bg-main); color: var(--nav-bg); border-bottom: 2px solid var(--border); width: 50px;"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($carrito as $index => $item): 
                        $subtotal = $item['precio'] * $item['cantidad'];
                    ?>
                    <tr>
                        <td>
                            <div style="font-weight: 800; color: var(--nav-bg);"><?= htmlspecialchars($item['nombre']) ?></div>
                            <small style="color: var(--text-muted); font-weight: 700;">#<?= htmlspecialchars($item['codigo']) ?></small>
                        </td>
                        <td style="text-align: center;">
                            <div style="display: inline-flex; align-items: center; background: var(--bg-main); border-radius: 30px; padding: 4px; border: 1px solid var(--border);">
                                <button class="btn-cantidad" style="width: 30px; height: 30px; border-radius: 50%; border: none; background: white; cursor: pointer; font-weight: 900; box-shadow: 0 2px 4px rgba(0,0,0,0.1);" data-index="<?= $index ?>" data-accion="disminuir">−</button>
                                <span style="font-weight: 900; padding: 0 15px; font-size: 1.1rem; color: var(--accent-blue);"><?= $item['cantidad'] ?></span>
                                <button class="btn-cantidad" style="width: 30px; height: 30px; border-radius: 50%; border: none; background: var(--accent-blue); color: white; cursor: pointer; font-weight: 900; box-shadow: 0 2px 4px rgba(0,0,0,0.2);" data-index="<?= $index ?>" data-accion="aumentar">+</button>
                            </div>
                        </td>
                        <td style="text-align: right; font-weight: 700;">$<?= number_format($item['precio'], 2) ?></td>
                        <td style="text-align: right; font-weight: 900; color: var(--nav-bg); font-size: 1.1rem;">$<?= number_format($subtotal, 2) ?></td>
                        <td style="text-align: center;">
                            <button type="button" class="btn-quitar" style="background: none; border: none; color: var(--accent-red); cursor: pointer; font-size: 1.3rem; transition: transform 0.2s;" data-index="<?= $index ?>" title="Eliminar ítem">
                                🗑️
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
