<?php

class Persona
{
    private $nombre;
    private $apellido;
    private $edad;
    private $documento;
    private $ciudad;
    private $profesion;

    // SET NOMBRE
    public function setNombre($nombre)
    {
        if (is_string($nombre) && trim($nombre) !== "") {
            $this->nombre = $nombre;
        }
    }

    // SET APELLIDO
    public function setApellido($apellido)
    {
        if (is_string($apellido) && trim($apellido) !== "") {
            $this->apellido = $apellido;
        }
    }

    // SET EDAD
    public function setEdad($edad)
    {
        if (is_int($edad) && $edad >= 0 && $edad <= 120) {
            $this->edad = $edad;
        }
    }

    // SET DOCUMENTO
    public function setDocumento($documento)
    {
        if (is_string($documento) && trim($documento) !== "") {
            $this->documento = $documento;
        }
    }

    // SET CIUDAD
    public function setCiudad($ciudad)
    {
        if (is_string($ciudad) && trim($ciudad) !== "") {
            $this->ciudad = $ciudad;
        }
    }

    // SET PROFESION
    public function setProfesion($profesion)
    {
        if (is_string($profesion) && trim($profesion) !== "") {
            $this->profesion = $profesion;
        }
    }

    // MÉTODO SALUDAR
    public function saludar()
    {
        echo "Hola, mi nombre es " . $this->nombre .
             " " . $this->apellido .
             ", tengo " . $this->edad .
             " años, vivo en " . $this->ciudad .
             " y soy " . $this->profesion . ".";
    }
}