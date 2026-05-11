<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

include 'conexion.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // verificar si la carpeta tiene subcarpetas o archivos asociados
    $stmt_check_sub = $conn->prepare("SELECT COUNT(*) AS total FROM carpetas WHERE subcarpeta_de = ?");
    $stmt_check_sub->bind_param("i", $id);
    $stmt_check_sub->execute();
    $resultado_sub = $stmt_check_sub->get_result();
    $subcarpetas = $resultado_sub->fetch_assoc()['total'];

    $stmt_check_arch = $conn->prepare("SELECT COUNT(*) AS total FROM archivos WHERE carpeta_id = ?");
    $stmt_check_arch->bind_param("i", $id);
    $stmt_check_arch->execute();
    $resultado_arch = $stmt_check_arch->get_result();
    $archivos = $resultado_arch->fetch_assoc()['total'];

    if ($subcarpetas > 0 || $archivos > 0) {
        // no se puede eliminar si contiene algo
        header("Location: ver_carpetas.php?error=La carpeta contiene subcarpetas o archivos");
        exit;
    }

    // proceder a eliminar si está vacía
    $stmt = $conn->prepare("DELETE FROM carpetas WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ver_carpetas.php?mensaje=carpeta_eliminada");
        exit;
    } else {
        echo "Error al eliminar la carpeta.";
    }
} else {
    echo "ID de carpeta no especificado.";
}
?>
