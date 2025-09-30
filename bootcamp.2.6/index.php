<?php
// Conectamos a la base de datos 'bootcamp' usando mysqli
$conexion = new mysqli('localhost', 'root', '35190851', 'bootcamp');

// Verificamos si la conexión fue exitosa
if ($conexion->connect_error) {
    die('Error de conexión: ' . $conexion->connect_error);
}

// Si el formulario fue enviado (usamos el método POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtenemos los datos enviados por el formulario
    $nombre = $_POST['nombre'];
    $rango = $_POST['rango'];
    $edad = $_POST['edad'];

    // Preparamos la consulta para evitar inyección SQL
    $stmt = $conexion->prepare("INSERT INTO soldados (nombre, rango, edad) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $nombre, $rango, $edad); // 's' para string, 'i' para integer
    $stmt->execute(); // Ejecutamos la consulta
    $stmt->close(); // Cerramos el statement
}

// Mostramos el formulario para agregar soldados
?>
<h2>Agregar Soldado</h2>
<form method="POST">
    Nombre: <input type="text" name="nombre" required><br>
    Rango: <input type="text" name="rango" required><br>
    Edad: <input type="number" name="edad" required><br>
    <input type="submit" value="Agregar">
</form>

<h2>Lista de Soldados</h2>
<?php
// Consultamos todos los soldados de la tabla
$resultado = $conexion->query("SELECT * FROM soldados");

// Recorremos cada fila del resultado y mostramos los datos
while ($fila = $resultado->fetch_assoc()) {
    // Mostramos el nombre y rango de cada soldado
    echo $fila['nombre'] . ' - ' . $fila['rango'] . ' - ' . $fila['edad'] . ' años<br>';
}

// Cerramos la conexión a la base de datos
$conexion->close();
?>