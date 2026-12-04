
<?php

function distanciaHamming($stringA, $stringB, $caseSensitive = true) {

    // Si no distingue mayúsculas y minúsculas
    if ($caseSensitive == false) {
        $stringA = strtolower($stringA);
        $stringB = strtolower($stringB);
    }

    // Comprobar si tienen la misma longitud
    if (strlen($stringA) != strlen($stringB)) {
        return -1;
    }

    // Contador de diferencias
    $distancia = 0;

    // Comparar carácter por carácter
    for ($i = 0; $i < strlen($stringA); $i++) {

        if ($stringA[$i] != $stringB[$i]) {
            $distancia++;
        }

    }

    return $distancia;
}

?>
