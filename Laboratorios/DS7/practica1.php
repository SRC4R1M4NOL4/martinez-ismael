<?php

// convercion de celsius a fahrenheit
$celcius = rand(0,900);
echo "La temperatura en celcius es:  ",  $celcius,"°C. <br>";

$temperatura = ($celcius * 1.8)+ 32; 
if ($temperatura < 50) {
    echo "La temperatura es fria.", $temperatura,"grados farenheit.";
} elseif ($temperatura >= 50 && $temperatura <= 86) {
    echo "La temperatura es templada.", $temperatura,"grados farenheit.";
} else ($temperatura > 86) {
    echo "La temperatura es caliente.", $temperatura,"grados farenheit.";
}



?>
