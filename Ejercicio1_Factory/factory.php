<?php


interface Personaje {
    public function atacar();
    public function velocidad();
}

class Esqueleto implements Personaje {
    public function atacar() {
        return "El Esqueleto lanza una flecha desde lejos 🏹";
    }

    public function velocidad() {
        return "Velocidad: media";
    }
}

class Zombi implements Personaje {
    public function atacar() {
        return "El Zombi ataca con mordidas 🧟‍♂️";
    }

    public function velocidad() {
        return "Velocidad: baja pero persistente";
    }
}


class PersonajeFactory {
    public static function crearPersonaje($nivel) {
        if ($nivel === 'facil') {
            return new Esqueleto();
        } elseif ($nivel === 'dificil') {
            return new Zombi();
        } else {
            throw new Exception("Nivel no válido. Usa 'facil' o 'dificil'.");
        }
    }
}


try {
   
    $nivel = 'facil';
    $personaje = PersonajeFactory::crearPersonaje($nivel);

    echo "Nivel: $nivel\n";
    echo $personaje->atacar() . "\n";
    echo $personaje->velocidad() . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
