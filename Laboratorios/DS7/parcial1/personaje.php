<?php
class personaje {
    public $nombre;
    public $mana;
    public $vida;

    public function __construct($nombre, $mana, $vida) {
        $this->nombre = $nombre;
        $this->mana = $mana = 200;
        $this->vida = $vida = 100;
    }
}


?>