<?php

// class Usuario {
//     // Propiedades
//     private string $nombre;
//     private string $email;
//     private int $edad;

//     // Constructor
//     public function __construct(string $nombre, string $email, int $edad) {
//         $this->nombre = $nombre;
//         $this->email = $email;
//         $this->edad = $edad;
//     }

//     // Métodos publicos

//     public function getNombre(): string {
//         return $this->nombre;
//     }

//     public function getEmail(): string {
//         return $this->email;
//     }

//     public function getEdad(): int {
//         return $this->edad;
//     }

//     public function setNombre(string $nombre): void {
//         $this->nombre = $nombre;
//     }

//     public function setEmail(string $email): void {
//         $this->email = $email;
//     }

//     public function setEdad(int $edad): void {
//         $this->edad = $edad;
//     }

//     public function esMayorDeEdad(): bool {
//         return $this->edad >= 18;
//     }
    
//     public function obtenerInfo(): string {
//         return "Nombre: {$this->nombre}, Email: {$this->email}, Edad: {$this->edad}";
//     }
// }

// $usuario = new Usuario("Guillermo", "guillermo@gmail.com", 22);

// print_r($usuario);

// echo $usuario->obtenerInfo();
// echo $usuario->esMayorDeEdad()? "Mayor de edad" : "Menor de edad";


/**
 * Ejercicio 1
 */
# Crear una clase Producto con propiedades (nombre, precio, stock) y métodos para calcular precio con IVA, verificar disponibilidad, y actualizar stock.


// class Producto {

//     private string $nombre;
//     private float $precio;
//     private int $stock;

//     public function __construct(string $nombre, float $precio, int $stock) {
//         $this->nombre = $nombre;
//         $this->precio = $precio;
//         $this->stock = $stock;
//     }

//     public function getNombre(): string {
//         return $this->nombre;
//     }

//     public function getPrecio(): float {
//         return $this->precio;
//     }

//     public function getStock(): int {
//         return $this->stock;
//     }

//     public function setNombre(string $nombre): void {
//         $this->nombre = $nombre;
//     }

//     public function setPrecio(float $precio): void {
//         $this->precio = $precio;
//     }

//     public function setStock(int $stock): void {
//         $this->stock = $stock;
//     }

//     public function calcularPrecioIVA(): float {
//         return $this->precio * 0.19;
//     }

//     public function verificarDisponibilidad(): bool {
//         return $this->stock > 0;
//     }

//     public function actualizarStock(int $cantidad): void {
//         $this->stock = $this->stock - $cantidad;
//     }
// }

// $producto = new Producto("Harina de Trigo", 300, 10);

// print_r($producto);

// echo $producto->calcularPrecioIVA() . "\n";
// $producto->actualizarStock(10) . "\n";
// print_r($producto);
// echo $producto->verificarDisponibilidad()? "Disponible" : "No disponible";






// Clase abstracta
abstract class Persona {
    protected string $nombre;
    protected string $email;
    
    public function __construct(string $nombre, string $email) {
        $this->nombre = $nombre;
        $this->email = $email;
    }
    
    abstract public function getTipo(): string;
    
    public function getNombre(): string {
        return $this->nombre;
    }
}

// Interface
interface Autenticable {
    public function login(string $password): bool;
    public function logout(): void;
}

// Trait
trait Timestamps {
    private ?string $createdAt = null;
    private ?string $updatedAt = null;
    
    public function setCreatedAt(): void {
        $this->createdAt = date('Y-m-d H:i:s');
    }
    
    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }
}


// Herencia
class Empleado extends Persona implements Autenticable {
    use Timestamps;
    
    private string $password;
    private float $salario;
    
    public function __construct(string $nombre, string $email, string $password, float $salario) {
        parent::__construct($nombre, $email);
        $this->password = password_hash($password, PASSWORD_DEFAULT);
        $this->salario = $salario;
        $this->setCreatedAt();
    }
    
    public function getTipo(): string {
        return "Empleado";
    }
    
    public function login(string $password): bool {
        return password_verify($password, $this->password);
    }
    
    public function logout(): void {
        echo "Empleado {$this->nombre} desconectado\n";
    }
    
    public function getSalario(): float {
        return $this->salario;
    }
}

// // Uso
// $empleado = new Empleado("Pedro", "pedro@empresa.com", "secret123", 2000);
// // print_r($empleado);

// // echo $empleado->getTipo(); // Empleado
// var_dump($empleado->login("secret123")); // true
// echo $empleado->logout(); // Empleado Pedro desconectado


# Crear un sistema de vehículos con clase abstracta Vehiculo, clases hijas Auto y Moto, interface Electrico y trait GPS.

abstract class Vehiculo {
    protected string $marca;
    protected string $modelo;
    protected float $precio;

    protected bool $diesel;

    public function __construct(string $marca, string $modelo, float $precio, bool $diesel) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->precio = $precio;
        $this->diesel = $diesel;
    }

    public function getMarca(): string {
        return $this->marca;
    }

    public function getModelo(): string {
        return $this->modelo;
    }

    public function getPrecio(): float {
        return $this->precio;
    }
    
}

interface Electrico {
    public function isElectric():bool;
}

trait GPS {
    private ?string $conGps = null;

    public function setConGps(): void {
        $this->conGps = true;
    }

    public function getconGps(): ?string {
        return $this->conGps;    
    }

}

class Carro extends vehiculo implements Electrico {

    use GPS;


    private string $adas;

    public function __construct(string $marca, string $modelo, float $precio, bool $diesel) {
        parent::__construct($marca, $modelo, $precio, $diesel);
        // $this->modelo = $modelo;
        $this->setConGps();
    }

    public function isElectric(): bool
    {
        return $this->diesel == false;
    }

    public function getconGps(): ?string {
        return $this->conGps;
    }
}

$carro = new Carro("hyunda","2014",10000,false);

print_r($carro) ."\n";

var_dump($carro->isElectric());