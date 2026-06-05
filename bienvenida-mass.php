<?php
$titulo = "Bienvenido a Mass — Minimarket los positivos";
$fecha = date("d/m/Y"); 
$cat1 = "Abarrotes";
$cat2 = "Bebidas";
$cat3 = "Dulces";
$promo = "¡Gran Oferta! preservativo mas +  1 chicle a solo S/ 5";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bienvenida</title>
</head>
<body>

    <h1><?= $titulo ?></h1>

    <p>Fecha: <?= $fecha ?></p>

    <ul>
        <li><?= $cat1 ?></li>
        <li><?= $cat2 ?></li>
        <li><?= $cat3 ?></li>
    </ul>

    <p><strong><?= $promo ?></strong></p>

</body>
</html>