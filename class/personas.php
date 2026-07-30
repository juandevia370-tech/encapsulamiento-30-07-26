<?php
class Persona
{
    private $nombre;
    private $edad;
    private $documento;
    private $ciudad;
    private $profesion;

    // Constructor
    public function __construct($nombre, $edad, $documento, $ciudad, $profesion)
    {
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->documento = $documento;
        $this->ciudad = $ciudad;
        $this->profesion = $profesion;
    }

        public function setDatos($nombre, $edad, $documento, $ciudad, $profesion)
    {
        $this->nombre = $nombre;
        $this->edad = $edad;
        $this->documento = $documento;
        $this->ciudad = $ciudad;
        $this->profesion = $profesion;
    }

    public function saludar()
    {
        echo "Hola, soy " . $this->nombre . 
             ", tengo " . $this->edad . " años y soy " . 
             $this->profesion . ".";
    }
}