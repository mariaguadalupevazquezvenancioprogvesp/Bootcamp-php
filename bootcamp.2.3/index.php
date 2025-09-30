


Ejemplo adicional:
$texto = "123";     // Esto es una cadena (string)
$numero = (int)$texto; // Aquí lo "casteamos o convertimos" a entero (integer)
•    Antes: $texto = "123" → tipo string.
•    Después: $numero = 123 → tipo integer.

¿Qué es isset() en PHP?
•    isset() es una función de comprobación.
•    Sirve para saber si una variable está definida y no es null.
•    Devuelve un booleano (true o false).

Ejemplo:
$nombre = "Mar";

if (isset($nombre)) {
    echo "La variable existe y tiene un valor";
}

En formularios (caso práctico)
Cuando el usuario llena un formulario y lo envía:
$a = isset($_POST["a"]) ? (float)$_POST["a"] : 0.0;

Aquí pasa lo siguiente:
1.    isset($_POST["a"]) → revisa si existe la clave "a" en el array $_POST.
     ○    Si el formulario fue enviado, será true.
     ○    Si no, será false.
2.    Operador ternario ?:
     ○    Si es true, convierte el valor a número decimal (float).
     ○    Si es false, le asigna 0.0 por defecto.

Diferencia entre isset() y empty()
•    isset($var) → ¿existe y no es null?
•    empty($var) → ¿existe y está vacío o es falso (0, "", null, false, [])?
Ejemplo:
$var = 0;

isset($var); // true (sí existe)
empty($var); // true (está "vacía" porque 0 se considera falso)

En resumen:
isset() sirve para validar si una variable existe antes de usarla.
En la calculadora, lo usamos para asegurarnos de que el usuario ya mandó los datos y no intentar operar con variables inexistentes.
