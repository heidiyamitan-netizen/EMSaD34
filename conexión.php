<?php
$conn = mysqli_connect("localhost", "root", "", "emsad34");
if (!$conn){
    diev ("Error de Conexion". mysqli_connect_error());
}
echo "Conexion exitosa";

?>