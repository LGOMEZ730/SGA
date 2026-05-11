<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

include 'conexion.php';

if (isset($_GET['id']) && isset($_GET['nuevo_nombre'])) {
    $id = intval($_GET['id']);
    $nuevo_nombre = trim($_GET['nuevo_nombre']);

    if ($nuevo_nombre === '') {
        header("Location: ver_carpetas.php?error=Nombre vacío");
        exit;
    }

    $stmt = $conn->prepare("UPDATE carpetas SET nombre = ? WHERE id = ?");
    $stmt->bind_param("si", $nuevo_nombre, $id);

    if ($stmt->execute()) {
        header("Location: ver_carpetas.php");
        exit;
    } else {
        echo "Error al renombrar la carpeta.";
    }
} else {
    echo "Parámetros faltantes.";
}
?>
