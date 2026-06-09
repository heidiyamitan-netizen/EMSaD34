<?php
include("conexión.php");

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$correo = $_POST['correo'];
$asunto = $_POST['asunto'];
$mensaje = $_POST['mensaje'];

$sql = "INSERT INTO mensajes (nombre, apellido, correo, asunto, mensaje)
VALUES ('$nombre', '$apellido', '$correo', '$asunto', '$mensaje')";

if(mysqli_query($conn, $sql)){
    echo "Datos gurdados correctamente";
}else{
    echo "Error: " . mysqli_error($conn);
}
?>