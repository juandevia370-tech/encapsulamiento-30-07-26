<?php

class Persona
{
    public $nombre;
    public $edad;
    public $documento;
    public $ciudad;
    public $profesion;

    public function saludar()
    {
        echo "Hola, mi nombre es " . $this->nombre .
             ", tengo " . $this->edad . " años y soy " .
             $this->profesion . ".";
    }
}