<?php

require_once 'clases/producto.php';

$producto = new Producto(
    'INC500',
    'Inca Kola 500ml',
    3.50,
    48
);

$producto->descontarStock(5);

echo "Stock actual: " . $producto->getStock();

?>