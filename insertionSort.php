<?php

require __DIR__ . '/vendor/autoload.php';

use App\EjercicioLogica;

$function = new EjercicioLogica();

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ordenar Lista con Insertion Sort</title>
</head>

<body>
    <h2>Ordenar Nombres con Insertion Sort</h2>
    <form method="post">
        <label for="nombres">Ingrese nombres separados por comas:</label><br><br>
        <input type="text" name="nombres" id="nombres" size="50"
            placeholder="Ejemplo: Carlos,Ana,Pedro,Lucía,Beatriz,Andres" required>
        <br><br>
        <input type="submit" value="Ordenar">
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Obtener nombres desde el formulario
        $entrada = $_POST['nombres'];
        $nombres = array_map('trim', explode(",", $entrada)); // separar por coma y eliminar espacios
    
        echo "<h3>Lista Original:</h3>";
        echo implode(", ", $nombres);

        // Ordenar
        $nombresOrdenados = $function->insertionSort($nombres);

        echo "<h3>Lista Ordenada (alfabéticamente):</h3>";
        echo implode(", ", $nombresOrdenados);
    }
    ?>
    <p>
        <a href="/">Ir a Inicio</a>
    </p>
</body>

</html>