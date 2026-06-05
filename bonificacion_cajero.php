<?php

$nombre = "Juan Perez";
$dni = "12345678";
$ventas = 25000;
$antiguedad = 3;
$tienda = "Mass Arequipa";

if ($ventas < 10000) {
    $bonoVentas = 0;
    $porcentaje = 0;
} elseif ($ventas <= 20000) {
    $bonoVentas = $ventas * 0.03;
    $porcentaje = 3;
} elseif ($ventas <= 35000) {
    $bonoVentas = $ventas * 0.05;
    $porcentaje = 5;
} else {
    $bonoVentas = $ventas * 0.07;
    $porcentaje = 7;
}

switch (true) {
    case ($antiguedad < 1):
        $bonoAntiguedad = 0;
        break;

    case ($antiguedad <= 2):
        $bonoAntiguedad = 50;
        break;

    case ($antiguedad <= 4):
        $bonoAntiguedad = 100;
        break;

    default:
        $bonoAntiguedad = 200;
}

$bonoTotal = $bonoVentas + $bonoAntiguedad;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bonificación de Cajero</title>
</head>
<body>

<h1>Reporte de Bonificación</h1>

<p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
<p><strong>DNI:</strong> <?php echo $dni; ?></p>
<p><strong>Tienda:</strong> <?php echo $tienda; ?></p>
<p><strong>Ventas:</strong> S/ <?php echo number_format($ventas, 2); ?></p>
<p><strong>Antigüedad:</strong> <?php echo $antiguedad; ?> años</p>

<hr>

<p><strong>Bono por ventas:</strong> S/ <?php echo number_format($bonoVentas, 2); ?></p>
<p><strong>Porcentaje aplicado:</strong> <?php echo $porcentaje; ?>%</p>

<p><strong>Bono por antigüedad:</strong> S/ <?php echo number_format($bonoAntiguedad, 2); ?></p>

<h2>Bono Total: S/ <?php echo number_format($bonoTotal, 2); ?></h2>

</body>
</html>
