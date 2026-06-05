<?php
// ============================================
// BOLETA DE PAGO - MINIMARKET MASS
// Trabajador: Carlos Eduardo Mamani Quispe
// Periodo: Mayo 2026
// Autor: [Tu nombre completo]
// ============================================

// 1. Datos del trabajador
$nombre      = "Carlos Eduardo Mamani Quispe";
$dni         = "74521893";
$cargo       = "Jefe de almacén";
$tienda      = "Mass Cayma";
$periodo     = "Mayo 2026";
$dias_trab   = 30;

// 2. Ingresos base
$sueldo_base      = 2850.00;
$asig_familiar    = 102.50;
$horas_extras     = 12;
$valor_hora_extra = 18.50;

// 3. Tasas de descuento
$tasa_afp   = 0.13;
$tasa_renta = 0.08;

// 4. Cálculos de ingresos
$monto_horas_extras = $horas_extras * $valor_hora_extra;         // 12 * 18.50 = 222.00
$total_ingresos     = $sueldo_base + $asig_familiar + $monto_horas_extras; // 3174.50

// 5. Cálculos de descuentos
$descuento_afp   = $total_ingresos * $tasa_afp;   // 13% del total ingresos = 412.685
$descuento_renta = $total_ingresos * $tasa_renta; // 8% del total ingresos  = 253.96
$total_descuentos = $descuento_afp + $descuento_renta; // 666.645

// 6. Sueldo neto
$sueldo_neto = $total_ingresos - $total_descuentos; // 2507.855 → S/ 2507.85

// BONUS: EsSalud (paga el empleador, no descuenta al trabajador)
$essalud_empleador = $sueldo_base * 0.09; // 9% del bruto = 256.50
$costo_total_empresa = $total_ingresos + $essalud_empleador;

// BONUS: Sueldo proporcional a 22 días
$sueldo_proporcional = ($sueldo_base / 30) * 22;

// BONUS: Fecha actual del sistema
$fecha_emision = date("d/m/Y");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boleta de Pago - <?php echo $nombre; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 30px;
            color: #333;
        }
        .boleta {
            max-width: 680px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 8px;
            overflow: hidden;
        }
        .encabezado {
            background-color: #0066B3;
            color: #fff;
            padding: 20px 28px;
        }
        .encabezado h1 {
            margin: 0 0 4px 0;
            font-size: 1.3rem;
        }
        .encabezado p {
            margin: 2px 0;
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .datos-trabajador {
            padding: 18px 28px;
            background: #f8fafd;
            border-bottom: 1px solid #e1e7f0;
            display: flex;
            flex-wrap: wrap;
            gap: 10px 40px;
            font-size: 0.92rem;
        }
        .datos-trabajador div span {
            color: #666;
        }
        .datos-trabajador div strong {
            color: #1a2332;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #eef5fc;
            color: #004F8C;
            text-align: left;
            padding: 10px 28px;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        td {
            padding: 9px 28px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.93rem;
            color: #4a5670;
        }
        td:last-child {
            text-align: right;
            font-family: monospace;
            color: #1a2332;
        }
        /* Sección de ingresos: fila con fondo verde suave */
        .seccion-ingresos td {
            background-color: #f0fbf4;
        }
        /* Sección de descuentos: fila con fondo rojo suave */
        .seccion-descuentos td {
            background-color: #fff5f5;
        }
        .fila-total td {
            font-weight: bold;
            background-color: #eef5fc;
            color: #004F8C;
            border-top: 2px solid #0066B3;
        }
        .fila-neto td {
            font-weight: bold;
            font-size: 1.05rem;
            background-color: #0066B3;
            color: #fff;
        }
        .fila-neto td:last-child {
            color: #fff;
        }
        .pie {
            padding: 14px 28px;
            font-size: 0.8rem;
            color: #999;
            text-align: center;
            border-top: 1px solid #e1e7f0;
        }
        .seccion-bonus {
            padding: 16px 28px;
            background: #fff8e6;
            border-top: 1px solid #f0e0a0;
            font-size: 0.88rem;
            color: #8a5a00;
        }
        .seccion-bonus h3 {
            margin: 0 0 8px 0;
            font-size: 0.9rem;
            color: #6a4000;
        }
        .seccion-bonus table td {
            background: transparent;
            color: #8a5a00;
            padding: 5px 0;
        }
        .seccion-bonus table td:last-child {
            color: #6a4000;
        }
    </style>
</head>
<body>

<div class="boleta">

    <!-- Encabezado -->
    <div class="encabezado">
        <h1>Boleta de Pago · Minimarket Mass</h1>
        <p>Periodo: <?php echo $periodo; ?> &nbsp;|&nbsp; Fecha de emisión: <?php echo $fecha_emision; ?></p>
    </div>

    <!-- Datos del trabajador -->
    <div class="datos-trabajador">
        <div><span>Trabajador: </span><strong><?php echo $nombre; ?></strong></div>
        <div><span>DNI: </span><strong><?php echo $dni; ?></strong></div>
        <div><span>Cargo: </span><strong><?php echo $cargo; ?></strong></div>
        <div><span>Tienda: </span><strong><?php echo $tienda; ?></strong></div>
        <div><span>Días trabajados: </span><strong><?php echo $dias_trab; ?></strong></div>
    </div>

    <!-- Tabla de boleta -->
    <table>

        <!-- Ingresos -->
        <tr><th colspan="2">Ingresos</th></tr>
        <tr class="seccion-ingresos">
            <td>Sueldo base</td>
            <td>S/ <?php echo number_format($sueldo_base, 2); ?></td>
        </tr>
        <tr class="seccion-ingresos">
            <td>Asignación familiar</td>
            <td>S/ <?php echo number_format($asig_familiar, 2); ?></td>
        </tr>
        <tr class="seccion-ingresos">
            <td>Horas extras (<?php echo $horas_extras; ?> h × S/ <?php echo number_format($valor_hora_extra, 2); ?>)</td>
            <td>S/ <?php echo number_format($monto_horas_extras, 2); ?></td>
        </tr>
        <tr class="fila-total">
            <td>Total ingresos</td>
            <td>S/ <?php echo number_format($total_ingresos, 2); ?></td>
        </tr>

        <!-- Descuentos -->
        <tr><th colspan="2">Descuentos</th></tr>
        <tr class="seccion-descuentos">
            <td>AFP (<?php echo ($tasa_afp * 100); ?>% del total ingresos)</td>
            <td>− S/ <?php echo number_format($descuento_afp, 2); ?></td>
        </tr>
        <tr class="seccion-descuentos">
            <td>Impuesto a la Renta 5ta (<?php echo ($tasa_renta * 100); ?>% del total ingresos)</td>
            <td>− S/ <?php echo number_format($descuento_renta, 2); ?></td>
        </tr>
        <tr class="fila-total">
            <td>Total descuentos</td>
            <td>− S/ <?php echo number_format($total_descuentos, 2); ?></td>
        </tr>

        <!-- Neto -->
        <tr class="fila-neto">
            <td>SUELDO NETO A PAGAR</td>
            <td>S/ <?php echo number_format($sueldo_neto, 2); ?></td>
        </tr>

    </table>

    <!-- BONUS: Información adicional -->
    <div class="seccion-bonus">
        <h3>Información adicional (referencia)</h3>
        <table>
            <tr>
                <td>EsSalud (9% bruto, paga el empleador)</td>
                <td>S/ <?php echo number_format($essalud_empleador, 2); ?></td>
            </tr>
            <tr>
                <td>Costo total para la empresa</td>
                <td>S/ <?php echo number_format($costo_total_empresa, 2); ?></td>
            </tr>
            <tr>
                <td>Sueldo proporcional a 22 días trabajados</td>
                <td>S/ <?php echo number_format($sueldo_proporcional, 2); ?></td>
            </tr>
        </table>
    </div>

    <!-- Pie -->
    <div class="pie">
        Este documento es una simulación con fines educativos · SENATI CFP Arequipa · Backend Developer Web
    </div>

</div>

</body>
</html>