<?php

require_once "../class/personas.php";


$persona1 = new Persona(
    "Juan",
    18,
    "1001",
    "La Dorada",
    "Programador"
);

$persona2 = new Persona(
    "Carlos",
    25,
    "1002",
    "Bogotá",
    "Ingeniero"
);

$persona3 = new Persona(
    "Ana",
    22,
    "1003",
    "Medellín",
    "Diseñadora"
);

$persona1->saludar();
echo "<br>";

$persona2->saludar();
echo "<br>";

$persona3->saludar();

?>