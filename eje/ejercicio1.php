<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST" action="ejercicio1.php">

    <div>
        <label for="cadena1">Cadena 1:</label>
        <input type="text" id="cadena1" name="cadena1" required>
    </div>

    <div>
        <label for="cadena2">Cadena 2:</label>
        <input type="text" id="cadena2" name="cadena2" required>
    </div>

    <div>
        <button type="submit">Enviar</button>
    </div>

</form>
    <?php

require_once "libreria_examen.php";

$resultado1 = null;
$resultado2 = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cadena1 = $_POST["cadena1"];
    $cadena2 = $_POST["cadena2"];

    // Primera llamada: no distingue mayúsculas
    $resultado1 = distanciaHamming($cadena1, $cadena2, false);

    // Segunda llamada: sí distingue mayúsculas
    $resultado2 = distanciaHamming($cadena1, $cadena2, true);

    if ($resultado1 == -1) {
        $error = "Error: las cadenas tienen distinta longitud.";
    }
}

?>
<?php

if ($error != "") {

    echo "<p>" . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "</p>";

} elseif ($resultado1 !== null) {

    echo "<p>Distancia case-insensitive: " .
        htmlspecialchars((string)$resultado1, ENT_QUOTES, "UTF-8") .
        "</p>";

    echo "<p>Distancia case-sensitive: " .
        htmlspecialchars((string)$resultado2, ENT_QUOTES, "UTF-8") .
        "</p>";

}

?>
</body>
</html>