<?php
// Ejemplo de diferentes tipos de arreglos en PHP

// 1. Arreglo indexado: se accede a los valores mediante índices numéricos
$armas = ["Espada", "Arco", "Lanza"]; // Creamos un arreglo con 3 armas
echo "Arma 1: " . $armas[0] . "<br>"; // Mostramos la primera arma del arreglo

// 2. Arreglo asociativo: se accede a los valores mediante claves
$soldado = [
    "nombre" => "Mar",
    "rango" => "Capitán",
    "edad"  => 35
]; // Creamos un arreglo con datos de un soldado
echo "Nombre: " . $soldado["nombre"] . "<br>"; // Mostramos el nombre del soldado

// 3. Arreglo multidimensional: arreglo que contiene otros arreglos
$peloton = [
    ["nombre" => "Angel", "arma" => "Espada"],
    ["nombre" => "Ana", "arma" => "Arco"]
]; // Creamos un pelotón, cada elemento es un arreglo asociativo
echo "Primer soldado: " . $peloton[0]["nombre"] . "<br>"; // Mostramos el nombre del primer soldado del pelotón

// --- Mini reto ---
// Crear un arreglo de 5 soldados con nombre y rango, y mostrarlos con foreach

// Creamos un arreglo llamado $soldados, cada elemento es un arreglo asociativo con "nombre" y "rango"
$soldados = [
    ["nombre" => "Carlos", "rango" => "Sargento"],
    ["nombre" => "Lucía", "rango" => "Teniente"],
    ["nombre" => "Miguel", "rango" => "Capitán"],
    ["nombre" => "Sofía", "rango" => "Cabo"],
    ["nombre" => "Javier", "rango" => "General"]
];

// Mostramos un título antes de la lista
echo "<h3>Lista de soldados:</h3>";

// Usamos foreach para recorrer cada soldado del arreglo
foreach ($soldados as $soldado) {
    // Mostramos el nombre y rango de cada soldado
    echo "Nombre: " . $soldado["nombre"] . " | Rango: " . $soldado["rango"] . "<br>";
}
?>