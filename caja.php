<?php
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funciones.php';

requiereAutenticacion();

$titulo = "Caja Registradora";
include __DIR__ . '/includes/header.php';

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}
// Cargar lista de clientes
$clientes = $conn->query("SELECT id, nombre, documento FROM clientes ORDER BY nombre ASC")->fetch_all(MYSQLI_ASSOC);
?>

<div class="container">
    <div id="mensaje_exito_contenedor">
    <?php if (isset($_GET['venta_exitosa'])): ?>
        <div class="alert alert-success">
            ✅ Venta procesada exitosamente.
        </div>
    <?php endif; ?>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 450px; gap: 2rem; align-items: start;">
        <!-- Panel Izquierdo: Entrada de Productos -->
        <div>
            <div class="card">
                <h3 style="margin-bottom: 1.5rem; font-weight: 700;">🔍 Ingreso de Productos</h3>
                
                <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
                    <div style="flex: 1; position: relative;">
                        <input type="text" id="codigo_input" class="form-control" style="font-size: 1.2rem; padding: 1.2rem;" placeholder="Escanee o ingrese código de barras..." autofocus>
                    </div>
                    <button class="btn btn-primary" style="padding: 0 2rem;" id="btn_agregar">Añadir</button>
                </div>

                <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
                    <button class="btn btn-secondary" style="flex: 1; justify-content: center;" onclick="toggleModal('modalBusqueda', true)">
                        🔎 Buscar por Nombre
                    </button>
                </div>
                
                <div id="mensaje_rapido" class="alert d-none" style="margin-bottom: 1.5rem;"></div>
                
                <div style="background: #f8f9fa; border-radius: var(--radius); padding: 2rem; text-align: center; border: 2px dashed var(--border);">
                    <div id="lista_productos_recientes">
                        <p style="color: var(--text-muted);">Los detalles del último producto escaneado aparecerán aquí.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Derecho: Carrito y Totales -->
        <aside style="position: sticky; top: 90px; height: calc(100vh - 120px); display: flex; flex-direction: column;">
            <div class="card" style="flex: 1; display: flex; flex-direction: column; overflow: hidden; padding: 1.5rem;">
                <h3 style="margin-bottom: 1rem; font-weight: 700;">🛒 Carrito</h3>
                
                <div style="margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border);">
                    <label style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Seleccionar Cliente</label>
                    <select id="cliente_id" class="form-control" style="border: none; padding: 0.5rem 0; font-weight: 700; background: transparent;">
                        <option value="">Consumidor Final (Anónimo)</option>
                        <?php foreach($clientes as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?> <?= $c['documento'] ? '('.$c['documento'].')' : '' ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="carrito_contenedor" style="flex: 1; overflow-y: auto; display: flex; flex-direction: column;">
                    <?php include __DIR__ . '/includes/carrito_html.php'; ?>
                </div>
            </div>
        </aside>
    </div>
</div>

<!-- Modal: Pago (Nativo) -->
<div id="modalPago" class="modal-overlay">
    <div class="modal-content-native">
        <div class="modal-header-native">
            <h2 style="font-weight: 800;">💰 Finalizar Venta</h2>
            <button class="btn-close-native" onclick="toggleModal('modalPago', false)">✕</button>
        </div>
        
        <div id="opciones_pago">
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Seleccione el método de pago:</p>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <button type="button" class="btn btn-secondary" style="padding: 1.5rem; justify-content: space-between; background: #f0fdf4; border: 1px solid #d1fae5; color: #065f46;" onclick="mostrarCalculoVuelto('efectivo')">
                    <span style="font-weight: 700; font-size: 1.2rem;">💵 Efectivo</span>
                    <span>➜</span>
                </button>
                <button type="button" class="btn btn-secondary" style="padding: 1.5rem; justify-content: space-between; background: #eff6ff; border: 1px solid #dbeafe; color: #1e40af;" onclick="enviarPago('tarjeta')">
                    <span style="font-weight: 700; font-size: 1.2rem;">💳 Tarjeta</span>
                    <span>➜</span>
                </button>
                <button type="button" id="btn_credito" class="btn btn-secondary d-none" style="padding: 1.5rem; justify-content: space-between; background: #fffbeb; border: 1px solid #fef3c7; color: #92400e;" onclick="mostrarCalculoVuelto('credito')">
                    <span style="font-weight: 700; font-size: 1.2rem;">📝 Crédito / Fiado</span>
                    <span>➜</span>
                </button>
            </div>
            <div id="msg_credito_info" style="margin-top: 1.5rem; text-align: center; color: var(--text-muted); font-size: 0.85rem;">
                ℹ️ Identifique un cliente para habilitar opción de crédito.
            </div>
        </div>

        <div id="calculo_vuelto" class="d-none">
            <button onclick="volverOpcionesPago()" style="background:none; border:none; cursor:pointer; color: var(--text-muted); margin-bottom: 1.5rem; font-weight: 700;">← Volver</button>
            <h3 id="titulo_metodo_pago" style="margin-bottom: 1.5rem;">Pago</h3>
            
            <div style="background: #f1f5f9; padding: 1.5rem; border-radius: var(--radius); text-align: center; margin-bottom: 1.5rem;">
                <small style="color: var(--text-muted); font-weight: 700;">TOTAL A COBRAR</small>
                <div id="vuelto_total_mostrar" style="font-size: 2.5rem; font-weight: 900; color: var(--accent-green);">$0.00</div>
            </div>

            <div class="form-group">
                <label id="label_monto_recibido">Monto Recibido</label>
                <input type="number" id="monto_recibido" class="form-control" style="font-size: 2rem; font-weight: 700; height: auto; text-align: center;" step="0.01" onkeyup="calcularVuelto()">
            </div>

            <div style="text-align: center; margin: 2rem 0;">
                <small id="label_resultado_pago" style="color: var(--text-muted); font-weight: 700;">VUELTO:</small>
                <div id="vuelto_mostrar" style="font-size: 2rem; font-weight: 800; color: var(--accent-green);">$0.00</div>
            </div>

            <button id="btn_confirmar_final" class="btn btn-primary" style="width: 100%; padding: 1.5rem; font-size: 1.2rem; justify-content: center;">
                ✅ CONFIRMAR Y FINALIZAR
            </button>
        </div>
    </div>
</div>

<!-- Modal: Búsqueda (Nativo) -->
<div id="modalBusqueda" class="modal-overlay">
    <div class="modal-content-native" style="max-width: 800px;">
        <div class="modal-header-native">
            <h2 style="font-weight: 800;">🔎 Buscador de Productos</h2>
            <button class="btn-close-native" onclick="toggleModal('modalBusqueda', false)">✕</button>
        </div>
        <div class="form-group">
            <input type="text" id="buscar_nombre_input" class="form-control" style="font-size: 1.2rem; padding: 1rem;" placeholder="Escriba nombre o código..." onkeyup="buscarProducto()">
        </div>
        <div id="resultados_busqueda" style="margin-top: 1.5rem; max-height: 400px; overflow-y: auto;">
            <p style="text-align: center; color: var(--text-muted); padding: 2rem;">Escriba para buscar en el inventario.</p>
        </div>
    </div>
</div>

<script>
// --- Sistema de Modales ---
function toggleModal(id, show) {
    const modal = document.getElementById(id);
    if (show) {
        limpiarMensajeExito();
        modal.classList.add('modal-show');
        if (id === 'modalBusqueda') setTimeout(() => document.getElementById('buscar_nombre_input').focus(), 100);
        if (id === 'modalPago') prepararModalPago();
    } else {
        modal.classList.remove('modal-show');
    }
}

// --- Mensajes de Éxito ---
function limpiarMensajeExito() {
    const contenedor = document.getElementById('mensaje_exito_contenedor');
    if (contenedor) contenedor.innerHTML = '';
}

// Limpiar la URL para evitar que el mensaje se repita al refrescar
if (window.location.search.includes('venta_exitosa')) {
    const newUrl = window.location.pathname;
    window.history.replaceState({}, document.title, newUrl);
}

// Cerrar modales al hacer clic fuera
window.onclick = function(event) {
    if (event.target.classList.contains('modal-overlay')) {
        event.target.classList.remove('modal-show');
    }
}
// --- Lógica del POS ---
function asignarEventosCarrito() {
    document.querySelectorAll('.btn-cantidad').forEach(btn => {
        btn.onclick = manejarCantidad;
    });
    document.querySelectorAll('.btn-quitar').forEach(btn => {
        btn.onclick = manejarQuitar;
    });
    const btnVaciar = document.getElementById('btn_vaciar');
    if (btnVaciar) btnVaciar.onclick = manejarVaciar;
    
    // Botón pagar abre el modal
    const btnPagar = document.getElementById('btn_pagar');
    if (btnPagar) btnPagar.onclick = () => toggleModal('modalPago', true);
}

function manejarCantidad(e) {
    const btn = e.currentTarget;
    const index = btn.dataset.index;
    const accion = btn.dataset.accion;
    fetch('cambiar_cantidad.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `index=${index}&accion=${accion}`
    }).then(res => res.text()).then(html => {
        document.getElementById('carrito_contenedor').innerHTML = html;
        asignarEventosCarrito();
    });
}

function manejarQuitar(e) {
    const btn = e.currentTarget;
    const index = btn.dataset.index;
    fetch('quitar_del_carrito.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `index=${index}`
    }).then(res => res.text()).then(html => {
        document.getElementById('carrito_contenedor').innerHTML = html;
        asignarEventosCarrito();
    });
}

function manejarVaciar() {
    if (!confirm('¿Vaciar carrito?')) return;
    fetch('vaciar_carrito.php', { method: 'POST' }).then(res => res.text()).then(html => {
        limpiarMensajeExito();
        document.getElementById('carrito_contenedor').innerHTML = html;
        asignarEventosCarrito();
    });
}

let totalCaja = 0;
let metodoPagoActual = '';

function prepararModalPago() {
    const totalInput = document.getElementById('carrito_total');
    if (!totalInput) return;
    totalCaja = parseFloat(totalInput.value);
    
    document.getElementById('opciones_pago').classList.remove('d-none');
    document.getElementById('calculo_vuelto').classList.add('d-none');
    document.getElementById('vuelto_total_mostrar').innerText = '$' + totalCaja.toFixed(2);
    document.getElementById('monto_recibido').value = '';
    
    actualizarOpcionesCredito();
}

function actualizarOpcionesCredito() {
    const clienteId = document.getElementById('cliente_id').value;
    const btnCredito = document.getElementById('btn_credito');
    const msgInfo = document.getElementById('msg_credito_info');
    if (clienteId !== '') {
        btnCredito.classList.remove('d-none');
        msgInfo.classList.add('d-none');
    } else {
        btnCredito.classList.add('d-none');
        msgInfo.classList.remove('d-none');
    }
}

function mostrarCalculoVuelto(metodo) {
    metodoPagoActual = metodo;
    document.getElementById('opciones_pago').classList.add('d-none');
    document.getElementById('calculo_vuelto').classList.remove('d-none');
    
    const titulo = document.getElementById('titulo_metodo_pago');
    const labelRecibido = document.getElementById('label_monto_recibido');
    const labelVuelto = document.getElementById('label_resultado_pago');
    
    if (metodo === 'efectivo') {
        titulo.innerText = '💵 Pago en Efectivo';
        labelRecibido.innerText = 'Monto Recibido:';
        labelVuelto.innerText = 'Vuelto a entregar:';
    } else {
        titulo.innerText = '📝 Venta a Crédito';
        labelRecibido.innerText = 'Abono Inicial (opcional):';
        labelVuelto.innerText = 'Saldo Pendiente:';
        document.getElementById('monto_recibido').value = 0;
    }
    
    document.getElementById('btn_confirmar_final').onclick = () => enviarPago(metodo);
    calcularVuelto();
    setTimeout(() => document.getElementById('monto_recibido').focus(), 150);
}

function volverOpcionesPago() {
    document.getElementById('opciones_pago').classList.remove('d-none');
    document.getElementById('calculo_vuelto').classList.add('d-none');
}

function calcularVuelto() {
    let recibido = parseFloat(document.getElementById('monto_recibido').value) || 0;
    const displayVuelto = document.getElementById('vuelto_mostrar');
    const btn = document.getElementById('btn_confirmar_final');
    
    if (metodoPagoActual === 'efectivo') {
        let vuelto = recibido - totalCaja;
        if (vuelto >= 0) {
            displayVuelto.innerText = '$' + vuelto.toFixed(2);
            displayVuelto.style.color = 'var(--accent-green)';
            btn.classList.remove('disabled');
        } else {
            displayVuelto.innerText = 'Faltan $' + Math.abs(vuelto).toFixed(2);
            displayVuelto.style.color = 'var(--accent-red)';
            btn.classList.add('disabled');
        }
    } else {
        let saldo = totalCaja - recibido;
        displayVuelto.innerText = '$' + (saldo > 0 ? saldo : 0).toFixed(2);
        displayVuelto.style.color = 'var(--accent-orange)';
        btn.classList.remove('disabled');
    }
}

function enviarPago(metodo) {
    const cliente_id = document.getElementById('cliente_id').value;
    const monto_recibido = document.getElementById('monto_recibido').value || 0;
    
    const btn = document.getElementById('btn_confirmar_final');
    btn.innerText = 'Procesando...';
    btn.classList.add('disabled');

    fetch('procesar_venta.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `metodo_pago=${metodo}&cliente_id=${cliente_id}&monto_recibido=${monto_recibido}`
    }).then(() => {
        window.location.href = 'caja.php?venta_exitosa=1';
    });
}

function agregarProducto() {
    const input = document.getElementById('codigo_input');
    const codigo = input.value.trim();
    if (!codigo) return;
    limpiarMensajeExito();

    fetch('agregar_al_carrito.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `codigo=${encodeURIComponent(codigo)}&cantidad=1`
    }).then(res => res.json()).then(data => {
        if (data.success) {
            document.getElementById('carrito_contenedor').innerHTML = data.html;
            input.value = '';
            input.focus();
            asignarEventosCarrito();
            mostrarMensaje('Producto añadido', 'success');
        } else {
            input.select();
            mostrarMensaje(data.error || 'No encontrado', 'danger');
        }
    });
}

function buscarProducto() {
    const q = document.getElementById('buscar_nombre_input').value.trim();
    const contenedor = document.getElementById('resultados_busqueda');
    if (q.length < 2) return;

    fetch(`buscar_productos.php?q=${encodeURIComponent(q)}`)
    .then(res => res.json()).then(data => {
        contenedor.innerHTML = '';
        if (data.length === 0) {
            contenedor.innerHTML = '<p style="text-align: center; padding: 2rem;">Sin resultados.</p>';
            return;
        }
        data.forEach(p => {
            const div = document.createElement('div');
            div.className = 'card';
            div.style.marginBottom = '0.5rem';
            div.style.cursor = 'pointer';
            div.style.padding = '1rem';
            div.innerHTML = `<div style="display:flex; justify-content:space-between; align-items:center;">
                                <div><strong>${p.nombre}</strong><br><small>${p.codigo}</small></div>
                                <div style="text-align:right;"><strong>$${p.precio_f}</strong><br><small>Stock: ${p.stock}</small></div>
                             </div>`;
            div.onclick = () => {
                document.getElementById('codigo_input').value = p.codigo;
                toggleModal('modalBusqueda', false);
                agregarProducto();
            };
            contenedor.appendChild(div);
        });
    });
}

function mostrarMensaje(text, type) {
    const m = document.getElementById('mensaje_rapido');
    m.innerText = text;
    m.className = `alert alert-${type}`;
    m.classList.remove('d-none');
    setTimeout(() => m.classList.add('d-none'), 2000);
}

document.addEventListener('DOMContentLoaded', () => {
    asignarEventosCarrito();
    document.getElementById('btn_agregar').onclick = agregarProducto;
    const inputCodigo = document.getElementById('codigo_input');
    inputCodigo.onkeypress = (e) => { if(e.key === 'Enter') agregarProducto(); };
    inputCodigo.onclick = limpiarMensajeExito;
    inputCodigo.oninput = limpiarMensajeExito;
    document.getElementById('cliente_id').onchange = actualizarOpcionesCredito;
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>