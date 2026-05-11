<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID de archivo no especificado.";
    exit;
}

$id = intval($_GET['id']);

$consulta = $conn->prepare("SELECT nombre_servidor, nombre_original, tipo FROM mtos_archivos WHERE id = ?");
$consulta->bind_param("i", $id);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows === 0) {
    echo "Archivo no encontrado en la base de datos.";
    exit;
}

$fila = $resultado->fetch_assoc();
$ruta = 'archivos_mtos/' . $fila['nombre_servidor'];

if (!file_exists($ruta)) {
    echo "Archivo no encontrado en el servidor.";
    exit;
}

// forzar descarga
header('Content-Description: File Transfer');
header('Content-Type: ' . $fila['tipo']);
header('Content-Disposition: attachment; filename="' . basename($fila['nombre_original']) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($ruta));
readfile($ruta);
exit;
