<?php
session_start();
if (!isset($_SESSION["usuario"]) || ($_SESSION["tipo_usuario"] === 'simple')) {
    echo "Acceso denegado.";
    exit;
}

include("conexion.php");

if (!isset($_GET["id"])) {
    echo "ID de archivo no proporcionado.";
    exit;
}

$id = intval($_GET["id"]);

// obtener nombre del archivo en el servidor
$stmt = $conn->prepare("SELECT nombre_servidor FROM mtos_archivos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "Archivo no encontrado.";
    exit;
}

$archivo = $resultado->fetch_assoc();
$nombreServidor = $archivo["nombre_servidor"];
$rutaArchivo = "archivos_mtos/" . $nombreServidor;

// eliminar archivo físico si existe
if (file_exists($rutaArchivo)) {
    unlink($rutaArchivo);
}

// eliminar registro en la base de datos
$stmt = $conn->prepare("DELETE FROM mtos_archivos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: mtos.php?mensaje=Archivo eliminado correctamente");
exit;
?>
