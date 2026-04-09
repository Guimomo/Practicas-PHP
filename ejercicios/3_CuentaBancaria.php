<?php
// EJERCICIO 3: POO Básica
// Ejercicio: Clase CuentaBancaria
// Crea la clase con propiedades titular, saldo y numeroCuenta. Implementa métodos para:
// depositar(float $monto): suma al saldo, lanza error si el monto es negativo
// retirar(float $monto): resta del saldo, lanza error si no hay fondos suficientes
// transferir(CuentaBancaria $destino, float $monto): mueve saldo entre dos cuentas
// getEstado(): retorna un array con los datos de la cuenta

class CuentaBancaria {
    private string $titular;
    private float $saldo;
    private string $numeroCuenta;

    public function __construct(string $titular, float $saldo, string $numeroCuenta) {
        $this->titular = $titular;
        $this->saldo = $saldo;
        $this->numeroCuenta = $numeroCuenta;
    }

    public function getTitular(): string {
        return $this->titular;
    }

    public function getSaldo(): float {
        return $this->saldo;
    }

    public function getNumeroCuenta(): string {
        return $this->numeroCuenta;
    }

    public function setTitular(string $titular): void {
        $this->titular = $titular;
    }
    
    public function setSaldo(float $saldo): void {
        $this->saldo = $saldo;
    }

    public function setNumeroCuenta(string $numeroCuenta): void {
        $this->numeroCuenta = $numeroCuenta;
    }

    public function depositar(float $monto): float {
        if ($monto < 0) {
            throw new Exception("El monto no puede ser negativo");
        }
        return $this->saldo = $this->saldo + $monto;
    }

    public function retirar(float $monto): float {
        if ($this->saldo >= $monto) {
            return $this->saldo = $this->saldo - $monto;
        } else {
            throw new Exception("No hay fondos suficientes");
        }
    }

    public function transferir(CuentaBancaria $destino, float $monto): void {
        if ($this->saldo >= $monto) {
            $this->saldo = $this->saldo - $monto;
            $destino->saldo = $destino->saldo + $monto;
        } else {
            throw new Exception("No hay fondos suficientes");
        }
    }

    public function getEstado(): array {
        return array(
            "titular" => $this->titular,
            "saldo" => $this->saldo,
            "numeroCuenta" => $this->numeroCuenta
        );
    }
}


//USO

echo ".\n" . "------------------------------ BANCO ------------------------------" . "\n";

$cuenta1 = new CuentaBancaria("Guillermo", 100000, "123456789");
$cuenta2 = new CuentaBancaria("Daniel", 200000, "987654321");

echo ".\n" . "Estado Cuenta 1: " . "\n";
print_r($cuenta1->getEstado())."\n";

echo "Estado Cuenta 2: " . "\n";
print_r($cuenta2->getEstado())."\n";

$cuenta1->depositar(50000);

echo "Estado Cuenta 1:" . ".\n";
print_r($cuenta1->getEstado())."\n";

$cuenta2->retirar(100000);

echo "Estado Cuenta 2:" . ".\n";
print_r($cuenta2->getEstado())."\n";

$cuenta1->transferir($cuenta2, 50000);

echo "----------------------- Estado final: " . "\n";

echo ".\n" . "Estado Cuenta 1: " . "\n";
print_r($cuenta1->getEstado())."\n";

echo "Estado Cuenta 2: " . "\n";
print_r($cuenta2->getEstado())."\n";