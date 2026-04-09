<?php

// # variables

// $texto = "Hola";
// $entero = 2;
// $decimal = 1.0;
// $isActive = true;

// echo $texto . $entero . $decimal;
// echo PHP_EOL;

// // Constantes
// define('IVA', 0.19);
// const MONEDA = 'COP';

// echo IVA;

// echo PHP_EOL;

// // Condicionales

// $edad = 18;

// if ($edad >= 18) {
//     echo "Mayor de edad";
// } else {
//     echo "Menor de edad";
// }

// echo PHP_EOL;
// // Switch
// $dia = "viernes";
// switch ($dia) {
//     case "lunes":
//         echo "Inicio de semana";
//         break;
//     case "viernes":
//         echo "Fin de semana laboral";
//         break;
//     default:
//         echo "Día normal";
// }

// echo PHP_EOL;

// // Loops
// for ($i = 0; $i < 5; $i++) {
//     echo "Número: $i\n";
// }

// $frutas = ["manzana", "pera", "uva"];
// foreach ($frutas as $fruta) {
//     echo "Fruta: $fruta\n";
// }

// echo PHP_EOL;

// echo 5 * 4;
// echo 5 + 4;
// echo 5 - 4;
// echo 5 / 4;
// echo 5 ** 4;

# Crear un script que calcule el precio final de un producto aplicando IVA y un descuento si el precio supera $1000.

// $titulo="Calculo de precios";

// const IVA = 0.19;
// const Descuento = 0.1;
// $precioFinal=0.0;

// $precio = readline("Por favor, ingresa un precio de producto: ");

// switch ($precio) {
//     case $precio<1000 :

//         $precioIVA = $precio*IVA;
//         $precioFinal = $precioIVA + $precio;
//         echo $precioFinal;
//         break;

//     case $precio>=1000 :

//         $precioIVA = $precio*IVA;
//         $precioFinal = $precioIVA + $precio - ($precio*Descuento);
//         echo $precioFinal;
//         break;
// } 