<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1 </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">
    <?php
    $precios = [
        'Procesador' => 240.50,
        'Placa Base' => 135.00,
        'Memoria RAM' => 85.90,
        'Tarjeta Gráfica' => 450.00,
        'Disco SSD' => 75.00
    ];
    $stock = [
        'Procesador' => 4,
        'Placa Base' => 0,
        'Memoria RAM' => 12,
        'Tarjeta Gráfica' => 2,
        'Disco SSD' => 9
    ];

    echo "<h3>1. Tabla de inventario</h3>";
    echo "<table border='1'>";
    echo "<tr>";
    echo "<th>Componentes</th>";
    echo "<th>precios</th>";
    echo "<th>Stock</th>";
    echo "<th>Valor total</th>";
    echo "<th>TOTAL: </th>";
    echo "</tr>";

    foreach ($precios as $comp => $precio) {
        echo "<tr>";
        echo "<td>" .  $comp . "</td>";
        echo "<td>" . number_format($precio, 2) . "</td>";

        if ($stock[$comp] > 0) {
            echo "<td>" . $stock[$comp] . " </td>";
        } else {
            echo "<td style='color: red;'>Sin existencias</td>";
        }

        $valorTotal =  $precio * $stock[$comp];
        echo "<td>" . $valorTotal . " </td>";
        echo "</tr>";
    }
    ?>

</body>
</html>