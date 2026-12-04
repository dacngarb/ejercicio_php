<?php

function esPrimo($num)
{
    if ($num < 2) {
        return false;
    }

    for ($i = 2; $i < $num; $i++) {
        if ($num % $i == 0) {
            return false;
        }
    }

    return true;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["n1"] >= 1 || $_POST["n1"] <= 20) {
        if ($_POST["op"] != 0) {
            $n1 = $_GET["n1"];
            $n2 = $_GET["n2"];
            $op = $_GET["op"];
            $resultado = match ($op) {
                "+" => $n1 + $n2,
                "-" => $n1 - $n2,
                "*" => $n1 * $n2,
                "/" => $n1 / $n2,
                "%" => $n1 % $n2,
            };
        } else {
            echo "error";
        }
        $contador = 0;
        for ($x = 1; $x <= $resultado; $x++) {
            if ($resultado % $x == 0) {
                $contador = $contador + 1;
            }

            if ($contador > 2) {
                break;
            }
        }
        if ($contador > 2) {
            echo $resultado . " no es primo";
        } else {
            echo $resultado . " es primo";
        }
    } else {
        echo "error";
    }
}
?>