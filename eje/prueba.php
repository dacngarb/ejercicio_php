
<?php

require_once "Conjunto.php";

$conjunto1 = new Conjunto(10);
$conjunto2 = new Conjunto(10);

// Añadimos elementos al conjunto 1
$conjunto1->incluir(1);
$conjunto1->incluir(2);
$conjunto1->incluir(3);
$conjunto1->incluir(4);

// Añadimos elementos al conjunto 2
$conjunto2->incluir(3);
$conjunto2->incluir(4);
$conjunto2->incluir(5);
$conjunto2->incluir(6);

// Mostramos los conjuntos
echo "Conjunto 1: " . $conjunto1 . "<br>";
echo "Conjunto 2: " . $conjunto2 . "<br>";

// Intersección
echo "Intersección: " .
    $conjunto1->interseccion($conjunto2) . "<br>";

// Unión
echo "Unión: " .
    $conjunto1->union($conjunto2) . "<br>";

// Diferencia
echo "Diferencia: " .
    $conjunto1->diferencia($conjunto2) . "<br>";

?>
