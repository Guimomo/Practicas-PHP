<?php
// EJERCICIO 1: Sintaxis y Control de Flujo
// Ejercicio: Calculadora de nómina
// Crea un script que reciba el salario base, las horas extras trabajadas y el valor por hora extra. Calcula:
// Total a pagar (salario + extras)
// Descuento de salud (4%) y pensión (4%)
// Salario neto final
// Imprime un resumen con todos los valores

const SALARIOBASE = 1500000;

$salud = 0.04;

$pension = 0.04;

$horasExtra = 2;

$valorHoraExtra = 60000;

$totalValorExtra = $horasExtra * $valorHoraExtra;

$sueldoMasExtra = SALARIOBASE + $totalValorExtra;

$descuentoSalud = $sueldoMasExtra * $salud;

$descuentoPension = $sueldoMasExtra * $pension;

$salarioNeto = $sueldoMasExtra - $descuentoSalud - $descuentoPension;

//PRINTS

echo "-------------------------- SALARIO --------------------------" ."\n";

echo "Salario base: " . SALARIOBASE . "\n";

echo "Horas extra: " . $horasExtra . " + " . "Valor por hora extra: " . $valorHoraExtra . " = " . $totalValorExtra . "\n";

echo "Total con horas extra: " . $sueldoMasExtra ."\n";

echo "Descuento de salud: " . $descuentoSalud . "\n";

echo "Descuento de salud: ". $salud . "  /  Descuento de pensión: " . $pension . "\n";

echo "Salario neto: " . $salarioNeto . "\n";