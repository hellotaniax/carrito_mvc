<?php
    include_once "./ModelCarrito.php";
    // Recibir parámetros
    $nombreProducto  = $_REQUEST['nombreProducto'];
    $cantidad        = $_REQUEST['cantidad'];
    $precioUnitario  = $_REQUEST['precioUnitario'];
    // Procesar a través del modelo
    $modelCarrito = new ModelCarrito();
    $modelCarrito->agregarProducto($nombreProducto, $precioUnitario, $cantidad);
    // Redirigir al listado
    header('Location: listado.php');
?>