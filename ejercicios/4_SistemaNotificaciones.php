<?php
// EJERCICIO 3: Herencia, Interfaces y Traits
// Ejercicio: Sistema de notificaciones
//     > Clase abstracta Notificacion con propiedades destinatario, mensaje y método abstracto enviar()
//     > Interface Loggeable con método registrarLog(): string
//     > Trait Formateador con método formatearMensaje(): string que agrega fecha y hora al mensaje
//     > Clases concretas NotificacionEmail y NotificacionSMS que extienden Notificacion, implementan Loggeable y usan el trait
// Bonus integrador: Crea un array de notificaciones mezcladas (Email y SMS) y recórrelas enviándolas todas con un foreach, 
// registrando cada log en un array de historial.

abstract class Notificacion {
    protected string $destinatario;
    protected string $mensaje;
    
    public function __construct(string $destinatario, string $mensaje) {
        $this->destinatario = $destinatario;
        $this->mensaje = $mensaje;
    }
    
    abstract public function enviar(): void;
}

interface Loggeable {
    public function registrarLog(): string;
}

trait Formateador {
    public function formatearMensaje(): string {
        return date('Y-m-d H:i:s') . " - " . $this->mensaje;
    }
}

class NotificacionEmail extends Notificacion implements Loggeable {
    use Formateador;

    public function enviar(): void {
        echo "Enviando EMAIL a {$this->destinatario}: " . $this->formatearMensaje() . PHP_EOL;
    }

    public function registrarLog(): string {
        return "Email enviado a {$this->destinatario}";
    }
}

class NotificacionSMS extends Notificacion implements Loggeable {
    use Formateador;

    public function enviar(): void {
        echo "Enviando SMS a {$this->destinatario}: " . $this->formatearMensaje() . PHP_EOL;
    }

    public function registrarLog(): string {
        return "SMS enviado a {$this->destinatario}";
    }
}

//Uso

$notificaciones = [
    new NotificacionEmail("correo@test.com", "Hola por email"),
    new NotificacionSMS("3001234567", "Hola por SMS"),
    new NotificacionEmail("otro@test.com", "Otro mensaje"),
];

$historial = [];

foreach ($notificaciones as $notificacion) {
    $notificacion->enviar();
    $historial[] = $notificacion->registrarLog();
}

echo PHP_EOL . "Historial:" . PHP_EOL;
print_r($historial);