<?php
$carrito = $_SESSION['carrito'] ?? [];
$total = calcularTotal($carrito);
?>
<input type="hidden" id="carrito_total" value="<?= $total ?>">
<div class="cart-items-container" style="flex: 1; overflow-y: auto; padding-right: 5px; margin-bottom: 1.5rem;">
    <?php if (empty($carrito)): ?>
        <div style="text-align: center; padding: 4rem 1rem; color: var(--text-muted);">
            <div style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;">🛒</div>
            <p style="font-weight: 700;">El carrito está vacío</p>
            <small>Escanee o busque un producto</small>
        </div>
    <?php else: ?>
        <?php foreach ($carrito as $index => $item): 
            $subtotal = $item['precio'] * $item['cantidad'];
        ?>
        <div class="card" style="padding: 1rem; margin-bottom: 0.8rem; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; border: 1px solid var(--border); box-shadow: none;">
            <div style="width: 50%;">
                <div style="font-weight: 700; font-size: 0.95rem; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?= htmlspecialchars($item['nombre']) ?>">
                    <?= htmlspecialchars($item['nombre']) ?>
                </div>
                <small style="color: var(--text-muted); font-size: 0.75rem;">
                    #<?= htmlspecialchars($item['codigo']) ?> • $<?= number_format($item['precio'], 2) ?>
                </small>
            </div>
            
            <div style="display: flex; align-items: center; background: #f1f5f9; border-radius: 20px; padding: 2px;">
                <button class="btn-cantidad" style="width: 25px; height: 25px; border-radius: 50%; border: none; background: white; cursor: pointer; color: var(--text-main); font-weight: bold;" data-index="<?= $index ?>" data-accion="disminuir">−</button>
                <span style="font-weight: 800; padding: 0 10px; font-size: 0.85rem; color: var(--accent-blue);"><?= $item['cantidad'] ?></span>
                <button class="btn-cantidad" style="width: 25px; height: 25px; border-radius: 50%; border: none; background: var(--accent-blue); cursor: pointer; color: white; font-weight: bold;" data-index="<?= $index ?>" data-accion="aumentar">+</button>
            </div>
            
            <div style="text-align: right; font-weight: 800; font-size: 1rem; color: var(--text-main); min-width: 80px;">
                $<?= number_format($subtotal, 2) ?>
            </div>
            
            <button type="button" class="btn-quitar" style="background: none; border: none; color: var(--accent-red); cursor: pointer; padding: 5px; font-size: 1.1rem;" data-index="<?= $index ?>" title="Quitar">
                🗑️
            </button>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div style="padding-top: 1.5rem; border-top: 2px solid var(--border);">
    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1.5rem;">
        <span style="color: var(--text-muted); font-weight: 700; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px;">Total a Cobrar</span>
        <span style="font-size: 2.2rem; font-weight: 900; color: var(--accent-green);">$<?= number_format($total, 2) ?></span>
    </div>
    
    <div style="display: flex; flex-direction: column; gap: 0.8rem;">
        <button type="button" id="btn_pagar" class="btn btn-primary <?= empty($carrito) ? 'disabled' : '' ?>" style="justify-content: center; padding: 1.2rem; font-size: 1.1rem; width: 100%; border-radius: var(--radius);">
            📦 PROCESAR VENTA
        </button>
        <?php if (!empty($carrito)): ?>
        <button type="button" id="btn_vaciar" class="btn btn-secondary" style="justify-content: center; color: var(--accent-red); background: #fee2e2; border: none;">
            Vaciar Carrito
        </button>
        <?php endif; ?>
    </div>
</div>