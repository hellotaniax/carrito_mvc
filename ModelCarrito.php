<?php
include_once "./Producto.php";

class ModelCarrito
{
    public function __construct()
    {
        //accedemos a la sesión web del usuario:
        session_start();
        //validar si ya existe el carrito en la sesión:
        if (!isset($_SESSION['carrito'])) {
            //si no existe, se crea un array nuevo:
            $_SESSION['carrito'] = [];
        }
    }

    public function agregarProducto($nombreProducto,$precioUnitario,$cantidad)
    {
        $producto = new Producto($nombreProducto, $precioUnitario, $cantidad);
        session_start();
        $_SESSION['carrito'][] = $producto; //también puede utilizarse la función array_push
    }

    public function obtenerProductos()
    {
        session_start();
        return $_SESSION['carrito'];
    }

    public function eliminarProducto($indice)
    {
        session_start();
        if (isset($_SESSION['carrito'][$indice])) {
            array_splice($_SESSION['carrito'], $indice, 1);
        }
    }
}
?>