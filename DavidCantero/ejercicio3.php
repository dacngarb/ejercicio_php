<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3</title>
</head>

<body>
    <form action="19ProcesoBOH.php" method="GET">
        <div class="mb-3">
            <label class="form-label">Introduce un texto:</label> <br>
            <textarea name="texto" id="texto" class="form-control" rows="3" required></textarea>
        </div>

        <div class="form-check">
            <input type="checkbox" name="analizar" id="analizar" class="form-check-input">
            <label class="form-check-label" for="analizar">Analizar texto</label>
        </div>
        <div class="form-check">
            <input type="checkbox" name="Procesar" id="Procesar" class="form-check-input">
            <label class="form-check-label" for="Procesar">Procesar lista de palabras</label>
        </div>

        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">
                Convertir
            </button>
        </div>

    </form>

    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $texto = $_POST["texto"];

        echo "<h5 class='mt-4 text-primary'>Resultado:</h5>";

        if ($_POST["tipo"] == "ambas") {

            if (isset($_POST["analizar"])) {
                $texto = $_POST["texto"];

                $palabras = explode(" ", $texto);

                $resultado = "";
                $palabraLarga = $palabras[0];

                for ($i = count($palabras) - 1; $i >= 0; $i--) {

                    $resultado = $resultado . $palabras[$i] . " ";
                }

                echo "<div class='alert alert-success mt-4'>";
                echo "Texto con las palabras en orden inverso: <strong>" . $resultado . "</strong>";
                echo "</div>";
                for ($i = 1; $i < count($palabras); $i++) {

                    if (strlen($palabras[$i]) > strlen($palabraLarga)) {
                        $palabraLarga = $palabras[$i];
                    }
                }

                echo "<div class='alert alert-success mt-4'>";
                echo "La palabra más larga es: <strong>" . $palabraLarga . "</strong>";
                echo "</div>";
                echo "<p class='alert alert-primary'>" . htmlspecialchars(trim($texto, "UTF-8")) . "</p>";
            }

            if (isset($_POST["Procesar"])) {

                echo "<div class='alert alert-warning'>";
                echo "</div>";
                echo "<p class='alert alert-success'> " . htmlspecialchars(mb_strtoupper($texto, "UTF-8")) . "</p>";
            }
        }
    }

    ?>

</body>

</html>