<?php
$host = "localhost";
$usuario = "root"; 
$contraseña = "";  
$base_datos = "espmor_archivos"; 

$conn = new mysqli($host, $usuario, $contraseña, $base_datos);

// verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
