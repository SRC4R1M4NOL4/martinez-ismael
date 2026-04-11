<?php
class enemigos{
    public $nombre;
    public $vida;
    public $ataque;

    public function __construct($nombre, $vida, $ataque) {
        $this->nombre = $nombre;
        $this->vida = $vida;
        $this->ataque = $ataque;
    }
}

?>