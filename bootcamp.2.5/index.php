<?php
// Mini reto: Formulario con nombre, edad y arma favorita. Procesa la información en PHP.

// Mostramos el formulario HTML SOLO si no se han enviado datos aún
if ($_SERVER["REQUEST_METHOD"] != "POST") {
?>
<!-- Formulario HTML para capturar nombre, edad y arma favorita -->
<form method="POST">
  Nombre: <input type="text" name="nombre" required><br>
  Edad: <input type="number" name="edad" required><br>
  Arma favorita:
  <select name="arma" required>
    <option value="Espada">Espada</option>
    <option value="Arco">Arco</option>
    <option value="Lanza">Lanza</option>
    <option value="Hacha">Hacha</option>
  </select><br>
  <input type="submit" value="Registrar">
</form>
<?php
} else {
  // Procesamos los datos recibidos por POST

  // Guardamos el nombre enviado por el formulario
  $nombre = $_POST['nombre'];
  // Guardamos la edad enviada por el formulario
  $edad = $_POST['edad'];
  // Guardamos el arma favorita enviada por el formulario
  $arma = $_POST['arma'];

  // Mostramos un mensaje confirmando el registro del soldado
  echo "Soldado $nombre, edad $edad años, con arma favorita: $arma, registrado.";
}
?>