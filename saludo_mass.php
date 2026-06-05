<?php

$hora = date("H");

if ($hora >= 5 && $hora <= 11) {
    $turno = "mañana";
} elseif ($hora <= 18) {
    $turno = "tarde";
} elseif ($hora <= 23) {
    $turno = "noche";
} else {
    $turno = "cerrado";
}

switch ($turno) {
    case "mañana":
        echo "Buenos días, bienvenido a Mass";
        break;

    case "tarde":
        echo "Buenas tardes, bienvenido a Mass";
        break;

    case "noche":
        echo "Buenas noches, bienvenido a Mass";
        break;

    default:
        echo "Tienda cerrada";
}
?>