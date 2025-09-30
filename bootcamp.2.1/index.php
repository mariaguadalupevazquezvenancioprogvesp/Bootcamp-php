*Imagen 1:*

html
<!DOCTYPE html> <!-- Declara que el documento es HTML5; ayuda al navegador a renderizar correctamente -->
<html lang="es"> <!-- El contenido principal está en español; mejora accesibilidad y SEO -->
<head> <!-- Cabecera del documento: metadatos y recursos no visibles directamente -->
    <meta charset="UTF-8"> <!-- Conjunto de caracteres: UTF-8 permite tildes, ñ, símbolos -->
    <title>Calculadora Básica en PHP</title> <!-- Título que se muestra en la pestaña del navegador -->
</head>
<body> <!-- Comienza el contenido visible de la página -->
    <h2>Calculadora Básica</h2> <!-- Encabezado para el usuario -->
    
    <!-- FORMULARIO: captura de datos del usuario -->
    <!-- action (omitido) => por defecto envía a esta misma URL; method="post" => manda datos en el cuerpo de la petición -->
    <form method="post"> <!-- Inicia formulario; POST evita mostrar datos en la URL y permite más volumen -->
        
        <!-- Etiqueta asociada al input con id="a"; al pulsar la etiqueta, enfoca el input -->
        <label for="a">Número 1:</label>
        <!-- type="number": pide números; los valores igualmente llegan como cadena a PHP -->
        <!-- step="any": PERMITE CUALQUIER DECIMAL; sin esto, el navegador valida "pasos" de 1 (0,1,2,...) -->
        <!-- name="a": clave con la que PHP recibirá el valor en $_POST['a'] -->
        <!-- id="a": necesario para vincular la etiqueta <label for="a"> -->
        <!-- required: el navegador no permite enviar el formulario si está vacío -->
        <input type="number" step="any" name="a" id="a" required>
        <br><br> <!-- Dos saltos de línea para separación visual (presentacional) -->
        
        <label for="b">Número 2:</label> <!-- Mismo concepto que el anterior pero para "b" -->
        <!-- step="any" otra vez para admitir decimales libres en el segundo número -->
        <input type="number" step="any" name="b" id="b" required>
        <br><br>
        
        <label for="operacion">Operación:</label> <!-- Texto asociado al <select id="operacion"> -->
        <!-- <select>: control desplegable; name="operacion" será la clave en $_POST['operacion'] -->
        <!-- required: obliga a elegir una opción (aunque ya hay una por defecto) -->
        <select name="operacion" id="operacion" required>
            <!-- Cada <option> tiene un value (lo que viaja al servidor) y un texto visible (lo que ve el usuario) -->
            <option value="suma">Suma (+)</option> <!-- value="suma" => string que usará PHP en el switch -->
            <option value="resta">Resta (-)</option>
            <option value="multiplicacion">Multiplicación (×)</option>
            <option value="division">División (÷)</option>
        </select>
        <br><br>
        
        <!-- type="submit": botón que envía el formulario -->
        <!-- value="Calcular": texto que aparece en el botón -->
        <input type="submit" value="Calcular">
    </form>
    
    <hr> <!-- Regla horizontal; separación visual entre formulario y resultado -->

<?php /* A partir de aquí corre PHP: lógica del lado servidor */ ?>

<?php
/**
