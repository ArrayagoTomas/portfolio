<?php
$conexion = new mysqli("localhost", "root", "", "portfolio");

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$descripcion = $_POST['descripcion'];

$sql = "INSERT INTO paginas (nombre, descripcion, email)
        VALUES ('$nombre', '$descripcion', '$email')";
if ($conexion->query($sql) === TRUE) {
    echo " Usuario guardado correctamente";
} else {
    echo " Error: No se pudo guardar";
}

header(header: 'Location: index.html');
exit;
?>
