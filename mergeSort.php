<?php

require __DIR__ . '/vendor/autoload.php';

use App\EjercicioLogica;

$function = new EjercicioLogica();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ordenar Lista con Merge Sort</title>
</head>

<body>
    <h2>Ordenar Lista de Palabras con Merge Sort</h2>
    <form method="post">
        <label>Ingresa palabras separadas por comas:</label><br><br>
        <input type="text" name="palabras" size="60" placeholder="Ejemplo: pera, manzana, uva, banano, kiwi">
        <br><br>
        <input type="submit" value="Ordenar">
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["palabras"])) {
        // Convertir la cadena en array
        $entrada = explode(",", $_POST["palabras"]);
        $entrada = array_map("trim", $entrada); // quitar espacios
    
        echo "<h3>Lista original:</h3>";
        echo "<pre>";
        print_r($entrada);
        echo "</pre>";

        // Ordenar con Merge Sort
        $ordenada = $function->mergeSort($entrada);


        echo "<h3>Lista ordenada alfabéticamente:</h3>";
        echo "<pre>";
        print_r($ordenada);
        echo "</pre>";
    }
    ?>
    <p>
        <a href="/">Ir a Inicio</a>
    </p>
</body>

</html>