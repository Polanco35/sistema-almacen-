<?php
require_once __DIR__ . '/funciones.php';
$carrito = $_SESSION['carrito'] ?? [];
$total = calcularTotal($carrito);
?>
<input type="hidden" id="carrito_total" value="<?= $total ?>">
<div style="padding-top: 1.5rem; border-top: 4px solid var(--border); margin-top: 1rem;">
    <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 2rem;">
        <span style="color: var(--nav-bg); font-weight: 800; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px;">TOTAL A COBRAR:</span>
        <span style="font-size: 3.5rem; font-weight: 950; color: var(--accent-green); line-height: 1; text-align: right;">$<?= number_format($total, 2) ?></span>
    </div>
    
    <div style="display: flex; flex-direction: column; gap: 1rem;">
        <button type="button" id="btn_pagar" class="btn btn-success <?= empty($carrito) ? 'd-none' : '' ?>" style="justify-content: center; padding: 1.5rem; font-size: 1.4rem; width: 100%; box-shadow: 0 10px 20px rgba(5,150,105,0.3); border-radius: 12px;">
            💰 COBRAR (F2)
        </button>
        <?php if (!empty($carrito)): ?>
        <button type="button" id="btn_vaciar" class="btn btn-secondary" style="justify-content: center; font-size: 0.9rem; padding: 0.8rem; background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5;">
            Vaciar Carrito
        </button>
        <?php endif; ?>
    </div>
</div>
