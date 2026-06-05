<?php

$monto = 150;

if ($monto < 30) {
    $porcentaje = 0;
} elseif ($monto < 100) {
    $porcentaje = 5;
} elseif ($monto < 200) {
    $porcentaje = 10;
} else {
    $porcentaje = 15;
}

$descuento = $monto * ($porcentaje / 100);
$total = $monto - $descuento;

echo "Monto: S/ $monto<br>";
echo "Descuento: $porcentaje%<br>";
echo "Ahorro: S/ $descuento<br>";
echo "Total: S/ $total";
?>