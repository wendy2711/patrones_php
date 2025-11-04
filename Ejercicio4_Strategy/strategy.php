<?php

interface EstrategiaSalida {
    public function mostrar($mensaje);
}

class SalidaConsola implements EstrategiaSalida {
    public function mostrar($mensaje) {
        echo "🖥️ Mensaje en consola: " . $mensaje . "\n";
    }
}

class SalidaArchivo implements EstrategiaSalida {
    public function mostrar($mensaje) {
        $archivo = "salida.txt";
        file_put_contents($archivo, "📄 Mensaje guardado: " . $mensaje);
        echo "✅ Mensaje guardado en el archivo: {$archivo}\n";
    }
}

class SalidaJSON implements EstrategiaSalida {
    public function mostrar($mensaje) {
        $json = json_encode(["mensaje" => $mensaje], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        echo "🔢 Formato JSON:\n" . $json . "\n";
    }
}

class Mensaje {
    private $estrategia;

    
    public function setEstrategia(EstrategiaSalida $estrategia) {
        $this->estrategia = $estrategia;
    }

    public function mostrar($mensaje) {
        $this->estrategia->mostrar($mensaje);
    }
}


$mensaje = new Mensaje();


echo "=== Ejemplo de Strategy Pattern ===\n\n";

$mensaje->setEstrategia(new SalidaConsola());
$mensaje->mostrar("¡Hola desde la consola!");

$mensaje->setEstrategia(new SalidaArchivo());
$mensaje->mostrar("Este mensaje se guarda en un archivo de texto.");

$mensaje->setEstrategia(new SalidaJSON());
$mensaje->mostrar("Mensaje en formato JSON");
?>
