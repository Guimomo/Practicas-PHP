<?php

// // Arrays indexados
// $numeros = [1, 2, 3, 4, 5];

// // Arrays asociativos
// $usuario = [
//     'nombre' => 'Guillermo',
//     'email' => 'guillermo@example.com',
//     'edad' => 30
// ];

// // Acceso a datos
// echo $numeros[0] . "\n";
// echo $numeros[1] . "\n";

// echo $usuario['nombre'] . "\n";
// echo $usuario['email'] . "\n";
// echo $usuario['edad'] . "\n";


// Funciones de arrays
// $dobles = array_map(fn($n) => $n * 2, $numeros);
// $pares = array_filter($numeros, fn($n) => $n % 2 === 0);

// var_dump($dobles);
// print_r($pares);


// Funciones personalizadas
// function calcularTotal(float $precio, float $iva = 0.19): float {
//     return $precio + ($precio * $iva);
// }

// echo calcularTotal(1000);

// Type hinting y return types
// function obtenerUsuario(int $id): array {
//     return [
//         'id' => $id,
//         'nombre' => 'Usuario ' . $id,
//         'activo' => true
//     ];
// }

// print_r(obtenerUsuario(1));

// Arrow functions

// $segundoValor = 3;

// $sumar = fn($a, $b) => $a + $b;

// $restar = function($a) use ($segundoValor) {
//     return $a - $segundoValor;
// };

// // echo $sumar(5, 3); // 8
// echo $restar(5); // 2


# Crear una función que reciba un array de productos (con nombre y precio) y devuelva solo los productos que cuesten más de $500, ordenados por precio descendente.

$productos = [
    [
        "nombre" => "Harina de trigo",
        "precio" => 300
    ],
    [
        "nombre" => "espagueti",
        "precio" => 510
    ],
    [
        "nombre" => "docena de huevos",
        "precio" => 1000
    ],
    [
        "nombre" => "media docena de tomates",
        "precio" => 500
    ]
];

$productoMayor = array_filter ($productos, fn($producto) => $producto['precio'] >= 500);


print_r($productoMayor);

usort($productos, function ($a, $b) {
    return $a['precio'] <=> $b['precio'];
});

print_r($productos);
