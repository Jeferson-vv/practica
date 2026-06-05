<?php

$subtotal = "120.50";
$igv = $subtotal * 0.18;
$total = $subtotal + $igv;

echo "Subtotal: S/ " . number_format($subtotal, 2) . "<br>";
echo "IGV (18%): S/ " . number_format($igv, 2) . "<br>";
echo "Total: S/ " . number_format($total, 2);
?>