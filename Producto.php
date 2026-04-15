<?php

class Producto
{
    private $nombreProducto;
    private $cantidad;
    private $precioUnitario;
    private $subtotal;

    function __construct($nombreProducto, $precioUnitario, $cantidad)
    {
        $this->nombreProducto = $nombreProducto;
        $this->precioUnitario = $precioUnitario;
        $this->cantidad = $cantidad;
        $this->subtotal = $cantidad * $precioUnitario;
    }
    function getNombreProducto()
    {
        return $this->nombreProducto;
    }
    function getPrecioUnitario()
    {
        return $this->precioUnitario;
    }
    function getCantidad()
    {
        return $this->cantidad;
    }
    function getSubtotal()
    {
        return $this->subtotal;
    }
    function setNombreProducto($nombreProducto)
    {
        $this->nombreProducto = $nombreProducto;
    }
    function setPrecioUnitario($precioUnitario)
    {
        $this->precioUnitario = $precioUnitario;
    }
    function setCantidad($cantidad)
    {
        $this->cantidad = $cantidad;
    }
    function setSubtotal($subtotal)
    {
        $this->subtotal = $subtotal;
    }
}