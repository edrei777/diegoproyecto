<?php

$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$bd = "navidadDB";


$conexion = new mysqli($servidor, $usuario, $contrasena, $bd);


if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}


$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$mensaje = $_POST['mensaje'];


$sql = "INSERT INTO mensajes_navidad (nombre, correo, mensaje)
        VALUES ('$nombre', '$correo', '$mensaje')";

if ($conexion->query($sql) === TRUE) {
    echo "🎉 Tu mensaje navideño se ha enviado correctamente!";
} else {
    echo "Error: " . $conexion->error;
}
 
$conexion->close();
?>
