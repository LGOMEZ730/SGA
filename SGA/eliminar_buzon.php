<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    echo "Acceso denegado.";
    exit;
}

include("conexion.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // obtener el nombre del archivo antes de eliminar
    $stmt = $conn->prepare("SELECT nombre_servidor FROM buzon_entrada WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $fila = $resultado->fetch_assoc();
        $nombre_servidor = $fila['nombre_servidor'];
        $ruta_archivo = "archivos_buzon/" . $nombre_servidor;

        // eliminar archivo del sistema si existe
        if (file_exists($ruta_archivo)) {
            unlink($ruta_archivo);
        }

        // eliminar registro de la base de datos
        $stmt_delete = $conn->prepare("DELETE FROM buzon_entrada WHERE id = ?");
        $stmt_delete->bind_param("i", $id);
        $stmt_delete->execute();

        // redirigir al buzón
        header("Location: buzon_entrada.php");
        exit;
    } else {
        echo "Archivo no encontrado.";
    }

    $stmt->close();
} else {
    echo "ID de archivo no especificado.";
}
?>
