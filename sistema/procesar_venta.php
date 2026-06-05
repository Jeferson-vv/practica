<?php

// DATOS DEL CLIENTE
$clienteNombre = "Juan Perez";
$clienteDni = "12345678";
$clienteTipo = "vip"; // regular, frecuente, vip

// PRODUCTOS
$productos = [
    [
        "nombre" => "Inca Kola",
        "categoria" => "bebidas",
        "precio" => 3.50,
        "cantidad" => 2
    ],
    [
        "nombre" => "Arroz Costeño",
        "categoria" => "abarrotes",
        "precio" => 5.80,
        "cantidad" => 3
    ],
    [
        "nombre" => "Leche Gloria",
        "categoria" => "lacteos",
        "precio" => 4.20,
        "cantidad" => 2
    ]
];

// MÉTODO DE PAGO
$metodoPago = "yape";
// VALIDACIÓN DNI

if (strlen($clienteDni) != 8) {
    exit("Error: DNI inválido.");
} elseif (!ctype_digit($clienteDni)) {
    exit("Error: El DNI solo debe contener números.");
}
// SALUDO

$hora = date("H");

if ($hora >= 5 && $hora <= 11) {
    $saludo = "Buenos días";
} elseif ($hora >= 12 && $hora <= 18) {
    $saludo = "Buenas tardes";
} elseif ($hora >= 19 && $hora <= 23) {
    $saludo = "Buenas noches";
} else {
    $saludo = "Tienda cerrada";
}
// TOTALES
$totalSubtotal = 0;
$totalIgv = 0;
$detalleProductos = [];

// RECORRER PRODUCTOS
foreach ($productos as $producto) {

    switch ($producto["categoria"]) {

        case "abarrotes":
        case "bebidas":
        case "lacteos":
        case "limpieza":
        case "aseo personal":
            $tasaIgv = 0.18;
            break;

        case "panaderia":
        case "frutas y verduras":
            $tasaIgv = 0;
            break;

        default:
            $tasaIgv = 0;
    }

    $subtotal = $producto["precio"] * $producto["cantidad"];
    $igvProducto = $subtotal * $tasaIgv;
    $totalProducto = $subtotal + $igvProducto;

    $detalleProductos[] = [
    "nombre" => $producto["nombre"],
    "categoria" => $producto["categoria"],
    "precio" => $producto["precio"],
    "cantidad" => $producto["cantidad"],
    "subtotal" => $subtotal,
    "igv" => $igvProducto,
    "total" => $totalProducto
];
  

    $totalSubtotal += $subtotal;
    $totalIgv += $igvProducto;
}
$totalAntesDescuento = $totalSubtotal + $totalIgv;
// DESCUENTO POR MONTO

if ($totalAntesDescuento < 30) {
    $descuentoMonto = 0;
    $porcentajeMonto = 0;

} elseif ($totalAntesDescuento < 100) {
    $descuentoMonto = $totalAntesDescuento * 0.05;
    $porcentajeMonto = 5;

} elseif ($totalAntesDescuento < 200) {
    $descuentoMonto = $totalAntesDescuento * 0.10;
    $porcentajeMonto = 10;

} else {
    $descuentoMonto = $totalAntesDescuento * 0.15;
    $porcentajeMonto = 15;
}
// DESCUENTO CLIENTE

switch ($clienteTipo) {

    case "frecuente":
        $porcentajeCliente = 2;
        break;

    case "vip":
        $porcentajeCliente = 5;
        break;

    default:
        $porcentajeCliente = 0;
}
$descuentoCliente =
    ($totalAntesDescuento - $descuentoMonto)
    * ($porcentajeCliente / 100);
$totalFinal =
    $totalAntesDescuento
    - $descuentoMonto
    - $descuentoCliente;
// MÉTODO DE PAGO

switch ($metodoPago) {

    case "efectivo":
        $mensajePago = "Pago en efectivo - exacto preferido";
        break;

    case "yape":
    case "plin":
        $mensajePago = "Mostrar QR del comercio";
        break;

    case "tarjeta":
        $mensajePago = "Insertar tarjeta en POS";
        break;

    default:
        $mensajePago = "Método de pago no válido";
}
$advertencia = "";

if ($totalFinal > 500 && $metodoPago == "efectivo") {
    $advertencia = "Se sugiere otro método para montos altos";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Comprobante MASS</title>

<style>

body{
    font-family: Arial, sans-serif;
    margin:40px;
}

.encabezado{
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th,td{
    border:1px solid #000;
    padding:8px;
    text-align:center;
}

.resumen{
    margin-top:20px;
}

.total{
    font-size:24px;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="encabezado">

<h1>MASS</h1>

<h3>Minimarket Mass</h3>

<p>
Fecha:
<?php echo date("d/m/Y H:i:s"); ?>
</p>

</div>

<hr>

<h2><?php echo $saludo . ", " . $clienteNombre; ?></h2>

<p><strong>DNI:</strong> <?php echo $clienteDni; ?></p>

<p><strong>Tipo Cliente:</strong> <?php echo strtoupper($clienteTipo); ?></p>

<h3>Detalle de Productos</h3>

<table>

<tr>
    <th>Producto</th>
    <th>Precio</th>
    <th>Cantidad</th>
    <th>Subtotal</th>
    <th>IGV</th>
    <th>Total</th>
    <th>Categoría</th>
</tr>

<?php foreach($detalleProductos as $item){ ?>


<tr>
   

<td><?php echo $item["nombre"]; ?></td>

<td>S/ <?php echo number_format($item["precio"],2); ?></td>

<td><?php echo $item["cantidad"]; ?></td>

<td>S/ <?php echo number_format($item["subtotal"],2); ?></td>

<td>S/ <?php echo number_format($item["igv"],2); ?></td>

<td>S/ <?php echo number_format($item["total"],2); ?></td>
<td><?php echo $item["categoria"]; ?></td>

</tr>

<?php } ?>

</table>

<div class="resumen">

<p>
<strong>Subtotal:</strong>
S/ <?php echo number_format($totalSubtotal,2); ?>
</p>

<p>
<strong>Total IGV:</strong>
S/ <?php echo number_format($totalIgv,2); ?>
</p>

<p>
<strong>Descuento por monto (<?php echo $porcentajeMonto; ?>%):</strong>
S/ <?php echo number_format($descuentoMonto,2); ?>
</p>

<p>
<strong>Descuento por cliente (<?php echo $porcentajeCliente; ?>%):</strong>
S/ <?php echo number_format($descuentoCliente,2); ?>
</p>

<h2 class="total">

TOTAL FINAL:
S/ <?php echo number_format($totalFinal,2); ?>

</h2>

</div>

<hr>

<h3>Método de Pago</h3>

<p><?php echo $mensajePago; ?></p>

<?php if($advertencia!=""){ ?>

<p>
<strong><?php echo $advertencia; ?></strong>
</p>

<?php } ?>

</body>
</html>