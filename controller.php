<?php
    include_once "./ModelCarrito.php";
    $modelCarrito = new ModelCarrito();
    $action = $_REQUEST['action'] ?? 'agregar';

    if ($action === 'eliminar') {
        $indice = isset($_REQUEST['indice']) ? intval($_REQUEST['indice']) : null;
        if ($indice !== null) {
            $modelCarrito->eliminarProducto($indice);
        }
    } else {
        $nombreProducto  = $_REQUEST['nombreProducto'];
        $cantidad        = $_REQUEST['cantidad'];
        $precioUnitario  = $_REQUEST['precioUnitario'];
        $modelCarrito->agregarProducto($nombreProducto, $precioUnitario, $cantidad);
    }

    header('Location: listado.php');
    exit;
?>