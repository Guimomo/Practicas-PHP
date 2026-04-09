<?php
// EJERCICIO 2: Arrays y Funciones
// Ejercicio: Carrito de compras
// Dado un array de productos con nombre, precio y cantidad, crea funciones para:
// Calcular el subtotal de cada producto (precio × cantidad)
// Filtrar productos con subtotal mayor a $200
// Calcular el total del carrito aplicando IVA del 19%
// Retornar el producto más caro del carrito

const IVA = 0.19;

$Carrito=[
    [
        "producto" => "Harina de trigo",
        "precio" => 15000,
        "cantidad" => 2
    ],

    [
        "producto" => "air fryer",
        "precio" => 300000,
        "cantidad" => 1
    ],

    [
        "producto" => "juego de sartenes",
        "precio" => 250000,
        "cantidad" => 1
    ],

    [
        "producto" => "Paquete de jugos",
        "precio" => 14000,
        "cantidad" => 1
    ],


    [
        "producto" => "Queso mozarella tajado",
        "precio" => 9000,
        "cantidad" => 4
    ]
];

echo "----------------------- Carrito de Compras -----------------------" . ".\n";

$subTotales = array_map(fn($producto)=> $producto['precio'] * $producto['cantidad'], $Carrito);

$filtroPrecios = array_filter($Carrito, fn($producto)=> $producto['precio'] * $producto['cantidad'] >= 200000);

$totalCarrito = array_reduce($subTotales, function($total, $subtotal) {
    return $total + $subtotal;
}, 0);

$totalconIVA = $totalCarrito * IVA;

$ProductoMasCaro = max(array_column($Carrito, 'precio'));

echo "> Subtotales de productos:" . "\n";
print_r($subTotales)."\n";

echo "\n";

echo "> Precios mayores a 200000: ". "\n";

print_r($filtroPrecios)."\n";

echo "> IVA: " . IVA . " - Total con IVA: " . $totalconIVA ."\n";

echo "> Total con IVA: " . $totalconIVA . "\n";

echo $totalCarrito;
foreach ($Carrito as $item) {
    if ($item['precio'] == $ProductoMasCaro) {
        echo "> Producto mas caro: " . $item["producto"] . " - precio: " . $ProductoMasCaro . "\n";
    }
}