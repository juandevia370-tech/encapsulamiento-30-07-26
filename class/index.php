<?php

require_once "personas.php";

// Objeto 1
$persona1 = new Persona();
$persona1->nombre = "";
$persona1->edad = -5;
$persona1->documento = "ABC123";
$persona1->ciudad = "12345";
$persona1->profesion = "";


// Objeto 2
$persona2 = new Persona();
$persona2->nombre = "Carlos";
$persona2->edad = "veinticinco";
$persona2->documento = "";
$persona2->ciudad = "Bogotá";
$persona2->profesion = "Ingeniero";


// Objeto 3
$persona3 = new Persona();
$persona3->nombre = "Ana";
$persona3->edad = 150;
$persona3->documento = "1003";
$persona3->ciudad = "Medellín";
$persona3->profesion = "12345";

$persona1->saludar();
echo "<br>";

$persona2->saludar();
echo "<br>";

$persona3->saludar();

?>