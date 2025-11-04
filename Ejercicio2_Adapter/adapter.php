<?php

interface SistemaOperativo {
    public function abrirArchivo($nombreArchivo);
}


class Windows10 implements SistemaOperativo {
    public function abrirArchivo($nombreArchivo) {
        return "📂 Windows 10 abre el archivo moderno: {$nombreArchivo}.win10";
    }

    public function formatoNuevo($nombreArchivo) {
        return "{$nombreArchivo}.win10";
    }
}

class Windows7 {
    public function abrirArchivoViejo($nombreArchivo) {
        return "📁 Windows 7 abre el archivo antiguo: {$nombreArchivo}.win7";
    }

    public function formatoAntiguo($nombreArchivo) {
        return "{$nombreArchivo}.win7";
    }
}


class Windows7Adapter implements SistemaOperativo {
    private $windows7;

    public function __construct(Windows7 $windows7) {
        $this->windows7 = $windows7;
    }

    public function abrirArchivo($nombreArchivo) {
        // Adaptamos el método de Windows7 al formato de Windows10
        return $this->windows7->abrirArchivoViejo($nombreArchivo);
    }
}

$win10 = new Windows10();
echo $win10->abrirArchivo("documento") . "\n";


$win7Adaptado = new Windows7Adapter(new Windows7());
echo $win7Adaptado->abrirArchivo("reporte") . "\n";
?>
