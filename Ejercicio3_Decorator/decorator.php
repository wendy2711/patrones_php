<?php

interface Personaje {
    public function obtenerDescripcion();
    public function obtenerPoder();
}

class GuerreroBasico implements Personaje {
    public function obtenerDescripcion() {
        return "Guerrero básico";
    }

    public function obtenerPoder() {
        return 10;
    }
}

abstract class PersonajeDecorator implements Personaje {
    protected $personaje;

    public function __construct(Personaje $personaje) {
        $this->personaje = $personaje;
    }

    public function obtenerDescripcion() {
        return $this->personaje->obtenerDescripcion();
    }

    public function obtenerPoder() {
        return $this->personaje->obtenerPoder();
    }
}

class Espada extends PersonajeDecorator {
    public function obtenerDescripcion() {
        return $this->personaje->obtenerDescripcion() . " con espada 🗡️";
    }

    public function obtenerPoder() {
        return $this->personaje->obtenerPoder() + 15;
    }
}

class Escudo extends PersonajeDecorator {
    public function obtenerDescripcion() {
        return $this->personaje->obtenerDescripcion() . " con escudo 🛡️";
    }

    public function obtenerPoder() {
        return $this->personaje->obtenerPoder() + 8;
    }
}

class PoderMagico extends PersonajeDecorator {
    public function obtenerDescripcion() {
        return $this->personaje->obtenerDescripcion() . " con poder mágico ✨";
    }

    public function obtenerPoder() {
        return $this->personaje->obtenerPoder() + 25;
    }
}

$guerrero = new GuerreroBasico();
echo $guerrero->obtenerDescripcion() . " | Poder: " . $guerrero->obtenerPoder() . "\n";

$guerreroConEspada = new Espada($guerrero);
echo $guerreroConEspada->obtenerDescripcion() . " | Poder: " . $guerreroConEspada->obtenerPoder() . "\n";

$guerreroConEspadaYEscudo = new Escudo($guerreroConEspada);
echo $guerreroConEspadaYEscudo->obtenerDescripcion() . " | Poder: " . $guerreroConEspadaYEscudo->obtenerPoder() . "\n";

$guerreroSuperPoderoso = new PoderMagico($guerreroConEspadaYEscudo);
echo $guerreroSuperPoderoso->obtenerDescripcion() . " | Poder: " . $guerreroSuperPoderoso->obtenerPoder() . "\n";
?>
