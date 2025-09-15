<?php

require __DIR__ . '/vendor/autoload.php';

use App\EjercicioLogica;

$function = new EjercicioLogica();

?>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Bubble Sort Descendente</title>
</head>

<body>
    <h2>Ordenar Lista con Bubble Sort (Descendente)</h2>

    <!-- Formulario para ingresar números separados por comas -->
    <form method="post">
        <label>Ingrese los números separados por comas:</label><br>
        <input type="text" name="numeros" size="50" placeholder="Ejemplo: 6, -2, 9, 1, -2, 8">
        <br><br>
        <input type="submit" value="Ordenar">
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["numeros"])) {
        // Obtener números desde el formulario
        $entrada = $_POST["numeros"];

        // Convertir a array (eliminar espacios con array_map y trim)
        $lista = array_map('intval', array_map('trim', explode(",", $entrada)));

        // Mostrar lista original
        echo "<h3>Lista original:</h3>";
        echo implode(", ", $lista) . "<br>";

        // Ordenar
        $function->bubbleSortDesc($lista);

        // Mostrar lista ordenada
        echo "<h3>Lista ordenada (descendente):</h3>";
        echo implode(", ", $lista) . "<br>";
    }
    ?>
    <p>
        <a href="/">Ir a Inicio</a>
    </p>

</body>

</html>