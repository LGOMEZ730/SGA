<?php
session_start();
require_once 'conexion.php';

if (!isset($_POST['id']) || empty($_POST['id'])) {
    header("Location: buzon_entrada.php?error=Falta ID");
    exit();
}

$id = intval($_POST['id']);

// verificar si se paso el nombre del archivo
$nombre_servidor = isset($_POST['archivo']) ? $_POST['archivo'] : '';

if (!empty($nombre_servidor)) {
    $archivo = "archivos_enviados/" . $nombre_servidor;
    if (file_exists($archivo)) {
        unlink($archivo); // eliminar archivo fisico
    }
}

// eeliminar registro en la base de datos
$stmt = $conn->prepare("DELETE FROM envios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: buzon_entrada.php?mensaje=archivo_eliminado");
exit();
?>
