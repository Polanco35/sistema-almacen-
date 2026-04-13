<?php
// Este archivo estaba interfiriendo con el proceso de ventas y causando registros vacíos (NULL).
// El botón de Pagar ahora apunta correctamente a procesar_venta.php
header('Location: caja.php');
exit;
?>