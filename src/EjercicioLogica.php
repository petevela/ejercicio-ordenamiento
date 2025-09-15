<?php

namespace App;

/**
 * Funciones para la tarea de php
 */

class EjercicioLogica
{
    function bubbleSortDesc(&$array){
        $n = count($array);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                // Comparar y cambiar si el actual es menor que el siguiente
                if ($array[$j] < $array[$j + 1]) {
                    $temp = $array[$j];
                    $array[$j] = $array[$j + 1];
                    $array[$j + 1] = $temp;
                }
            }
        }
    }

    // Función Merge Sort
    function mergeSort($array)
    {
        // Si el array tiene 1 o menos elementos, ya está ordenado
        if (count($array) <= 1) {
            return $array;
        }

        // Dividir el array en dos mitades
        $middle = intdiv(count($array), 2);
        $left = array_slice($array, 0, $middle);
        $right = array_slice($array, $middle);

        // Ordenar recursivamente cada mitad
        $left = $this->mergeSort($left);
        $right = $this->mergeSort($right);

        // Combinar ambas mitades
        return $this->merge($left, $right);
    }

    // Función para mezclar y ordenar dos mitades
    function merge($left, $right)
    {
        $result = [];
        $i = $j = 0;

        // Comparar elementos de ambas mitades
        while ($i < count($left) && $j < count($right)) {
            if (strcasecmp($left[$i], $right[$j]) <= 0) { // strcasecmp ignora mayúsculas/minúsculas
                $result[] = $left[$i];
                $i++;
            } else {
                $result[] = $right[$j];
                $j++;
            }
        }

        // Agregar los elementos restantes
        while ($i < count($left)) {
            $result[] = $left[$i];
            $i++;
        }
        while ($j < count($right)) {
            $result[] = $right[$j];
            $j++;
        }

        return $result;
    }

    // Función para ordenar con Insertion Sort
    function insertionSort($array)
    {
        $n = count($array);
        for ($i = 1; $i < $n; $i++) {
            $key = $array[$i];
            $j = $i - 1;

            // Mueve los elementos que son mayores que $key una posición adelante
            while ($j >= 0 && strcmp($array[$j], $key) > 0) {
                $array[$j + 1] = $array[$j];
                $j = $j - 1;
            }
            $array[$j + 1] = $key;
        }
        return $array;
    }

}