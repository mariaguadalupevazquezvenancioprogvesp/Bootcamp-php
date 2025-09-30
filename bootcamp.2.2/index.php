

<?php
$variable = true;   // Ahora es booleano

function calcular($a, $b, $operacion) { // Definición de función con 3 parámetros
    // switch: selecciona un bloque según el valor exacto de $operacion
    switch ($operacion) {
        case "suma": // Coincide con value="suma" del <option>
            return $a + $b; // Operador + (suma), return sale de la función y entrega el resultado
            // (No hace falta "break" porque return ya corta la ejecución)
        case "resta":
            return $a - $b; // Operador - (resta)
        case "multiplicacion":
            return $a * $b; // Operador * (multiplicación)
        case "division":
            // Operador ternario condicional: condición ? valor_si_verdadero : valor_si_falso
            // Validación para evitar división entre 0 (error matemático/Infinity)
            return ($b != 0) ? $a / $b : "Error: división por cero";
        default: // Si $operacion tiene un valor no previsto
            return "Operación no válida"; // Mensaje de error por buena práctica
    }
}

/* PROCESAMIENTO DEL FORMULARIO: solo se ejecuta si el usuario acaba de enviar (POST) */
if ($_SERVER["REQUEST_METHOD"] === "POST") { // $_SERVER['REQUEST_METHOD'] => método HTTP usado; uso ===
(comparación estricta)
    // $_POST es un array superglobal con los datos del formulario (clave = name del input)
    // Convertimos a float para asegurar tipo numérico en operaciones (los inputs llegan como cadena)
    $a = isset($_POST["a"]) ? (float) $_POST["a"] : 0.0; // (float): conversión explícita a número decimal
    $b = isset($_POST["b"]) ? (float) $_POST["b"] : 0.0;
    $operacion = isset($_POST["operacion"]) ? $_POST["operacion"] : ""; // String con la operación elegida
    
    // Llamada a la función con los datos capturados
    $resultado = calcular($a, $b, $operacion); // Resultado puede ser número o texto de error
    
    // echo imprime HTML. htmlspecialchars evita que, si $resultado fuese texto con caracteres especiales, rompa el HTML
    // (Defensa básica XSS, aunque aquí solo imprimimos número o mensajes controlados)
    echo "<h3>Resultado: " . htmlspecialchars((string)$resultado, ENT_QUOTES, "UTF-8") . "</h3>";
}
?>
</body> <!-- Cierra el contenido visible -->
</html> <!-- Fin del documento HTML -->

NOTAS CLAVE:
step="any": en <input type="number">, define el incremento permitido.
Sin step, el navegador asume step="1" (solo enteros).
Con step="0.01", acepta múltiplos de 0.01 (útil en precios).
Con step="any", acepta cualquier decimal (2.5, 0.333, 1.2345...), y el navegador no marca "step mismatch".
required: validación del lado del navegador; impide enviar si el campo está vacío.
name: es la clave con la que recibes el dato en PHP ($_POST['name']).
id + label for: accesibilidad y usabilidad (clic en la etiqueta enfoca el campo). Enlaza for="a" con id="a".
method="post": envía en el cuerpo de la petición (no en la URL, a diferencia de GET).
$_SERVER["REQUEST_METHOD"]: te dice si la página se cargó "normal" (GET) o por envío de formulario (POST).
=== vs ==: === compara tipo y valor (más estricto y recomendado).
switch + return: usamos return dentro de cada case, por eso no se necesita break.
Ternario ?: condición ? si_true : si_false; lo usamos para chequear división por cero.
Conversión (float): garantiza que lo que llega como texto numérico se convierta a número real antes de operar.
