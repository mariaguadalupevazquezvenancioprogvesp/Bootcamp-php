<?php
// registro_y_listado_soldados.php
// Este archivo permite registrar nuevos soldados y mostrar la lista completa, todo en un solo archivo

// Conectamos a la base de datos 'bootcamp'
$conexion = new mysqli('localhost', 'root', '', 'bootcamp');

// Verificamos si la conexión fue exitosa
if ($conexion->connect_error) {
    die('Error de conexión: ' . $conexion->connect_error);
}

// Si el formulario fue enviado (método POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtenemos los datos enviados por el formulario
    $nombre = $_POST['nombre'];
    $rango = $_POST['rango'];
    $edad = $_POST['edad'];

    // Insertamos el nuevo soldado, incluyendo el campo edad
    $conexion->query("INSERT INTO soldados (nombre, rango, edad) VALUES ('$nombre', '$rango', '$edad')");

    // Mostramos un mensaje de confirmación
    echo "Soldado registrado.<br><br>";
}

// Mostramos el formulario para registrar un soldado
?>
<h2>Registrar Soldado</h2>
<form method='POST'>
  Nombre: <input type='text' name='nombre' required><br>
  Rango: <input type='text' name='rango' required><br>
  Edad: <input type='number' name='edad' required><br>
  <input type='submit' value='Registrar'>
</form>

<h2>Lista de Soldados</h2>
<?php
// Consultamos todos los soldados de la tabla, incluyendo la edad
$resultado = $conexion->query("SELECT * FROM soldados");

// Recorremos cada fila y mostramos los datos, incluyendo la edad
while($fila = $resultado->fetch_assoc()) {
    echo $fila['nombre'] . ' - ' . $fila['rango'] . ' - ' . $fila['edad'] . ' años<br>';
}

// Cerramos la conexión a la base de datos
$conexion->close();
?>