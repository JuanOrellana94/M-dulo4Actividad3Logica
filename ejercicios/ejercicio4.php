<?php

//   Problema de Bucle Anidado:
//Escribe un programa que utilice bucles anidados para imprimir un 
//patrón de asteriscos en forma de pirámide.

function createPyramid(int $height){
    echo "<h3>Piramide <a href='./'>Regresar</a></small></h3>";
    for ($i = 1; $i <= $height; $i++) {
        // Espacios en blanco a la izquierda
        for ($j = $i; $j < $height; $j++) {
            echo "&nbsp;&nbsp;";
        }
        // Asteriscos
        for ($k = 1; $k <= (2 * $i - 1); $k++) {
            echo "*";
        }
        echo "<br>";
    }
}

$height=25;
createPyramid($height);
?>