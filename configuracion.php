<?php
require_once 'conexion.php';
require_once 'includes/auth.php';
requiereAdmin();

$titulo = "Configuración del Almacén";
include 'includes/header.php';

$logo_path = 'uploads/logo_corporativo.png';

// Procesar carga de logo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['logo'])) {
    $file = $_FILES['logo'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];

    if (in_array($ext, $allowed)) {
        if (move_uploaded_file($file['tmp_name'], $logo_path)) {
            $_SESSION['mensaje'] = "Logo actualizado correctamente.";
            $_SESSION['tipo_mensaje'] = "success";
        } else {
            $_SESSION['mensaje'] = "Error al subir el archivo.";
            $_SESSION['tipo_mensaje'] = "danger";
        }
    } else {
        $_SESSION['mensaje'] = "Solo se permiten archivos JPG, JPEG y PNG.";
        $_SESSION['tipo_mensaje'] = "danger";
    }
    header("Location: configuracion.php");
    exit;
}

// Eliminar logo
if (isset($_GET['eliminar'])) {
    if (file_exists($logo_path)) {
        unlink($logo_path);
        $_SESSION['mensaje'] = "Logo eliminado correctamente.";
        $_SESSION['tipo_mensaje'] = "success";
    }
    header("Location: configuracion.php");
    exit;
}
?>

<div class="container">
    <div class="page-header">
        <div>
            <h1 style="font-weight: 800;">Identidad Corporativa</h1>
            <p style="color: var(--text-muted);">Personalice el logo que aparecerá en el sistema.</p>
        </div>
    </div>

    <div class="card" style="max-width: 600px; margin: 0 auto; margin-top: 2rem;">
        <h3 style="margin-bottom: 1.5rem; font-weight: 800;">Logo del Almacén</h3>
        
        <div style="text-align: center; background: #f8fafc; padding: 2rem; border-radius: 12px; border: 2px dashed var(--border); margin-bottom: 2rem;">
            <?php if (file_exists($logo_path)): ?>
                <img src="<?= $logo_path ?>?v=<?= time() ?>" alt="Logo Actual" style="max-height: 120px; border-radius: 8px;">
                <div style="margin-top: 1.5rem;">
                    <a href="configuracion.php?eliminar=1" class="btn btn-danger" style="background: none; border: 1px solid var(--accent-red); color: var(--accent-red); padding: 0.6rem 1.2rem;" onclick="return confirm('¿Está seguro de eliminar el logo corporativo?')">Eliminar Logo</a>
                </div>
            <?php else: ?>
                <div style="font-size: 3rem; margin-bottom: 1rem;">🏢</div>
                <p style="color: var(--text-muted); font-weight: 700;">Sin logo corporativo configurado.</p>
                <p style="font-size: 0.85rem; color: var(--text-muted);">Se mostrará el nombre por defecto en el sistema.</p>
            <?php endif; ?>
        </div>

        <form action="configuracion.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label style="font-weight: 800; display: block; margin-bottom: 0.8rem; font-size: 1.1rem;">Seleccionar Imagen</label>
                <input type="file" name="logo" class="form-control" accept="image/*" required onchange="previewImage(this)" style="padding: 1rem; border: 2px solid var(--border);">
                <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.8rem; font-weight: 600;">Formatos permitidos: JPG, PNG. Se recomienda fondo transparente.</p>
            </div>
            
            <div id="preview-container" class="d-none" style="margin: 2rem 0; text-align: center; padding: 1rem; background: #fff; border: 1px solid var(--border); border-radius: 8px;">
                <p style="font-weight: 800; font-size: 0.9rem; margin-bottom: 1rem; color: var(--accent-blue);">Previsualización:</p>
                <img id="logo-preview" src="#" alt="Previsualización" style="max-height: 80px; margin: 0 auto; display: block;">
            </div>

            <div style="margin-top: 2.5rem;">
                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 1.4rem; font-size: 1.2rem; font-weight: 900; box-shadow: 0 10px 15px -3px rgba(30,58,138,0.2);">GUARDAR IMAGEN</button>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(input) {
    const container = document.getElementById('preview-container');
    const preview = document.getElementById('logo-preview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            container.classList.remove('d-none');
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        container.classList.add('d-none');
    }
}
</script>

<?php include 'includes/footer.php'; ?>
