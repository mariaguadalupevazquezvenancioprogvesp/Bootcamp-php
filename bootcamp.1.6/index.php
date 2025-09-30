<?php
//mini reto, funcion q reciba nombre, rango y muestre…

function saludo() {
    echo "Bienvenido a la mision, sargento Willy. <br>";
}

function disparar($arma) {
    echo "atacando con una $arma <br>";
}

function sumar($a, $b) {
    return $a + $b;
}

function presentacion($nombre, $rango) {
    echo "Soy $nombre, rango $rango, señor, si señor<br>";
}

saludo();
disparar("espada de maicra");
echo "Los heridos son: " . sumar(5, 7) . "<br>";

presentacion("Willy ", "Sargento");
?>