<?php
session_start();
if (!isset($_SESSION['usuario']) || !isset($_SESSION['nombre']) || !isset($_SESSION['area'])) {
    echo "Faltan datos de sesión.";
    exit();
}

include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $de_area = $_SESSION['area'];
    $para_area = $_POST['para_area'];
    $mensaje = $_POST['mensaje'];
    $subido_por = $_SESSION['nombre']; // sin apellido
    $fecha_envio = date('Y-m-d H:i:s');

    echo '<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Enviando Archivos</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    </head>
    <body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Procesando Envío de Archivos...</h4>
        </div>
    ';

    foreach ($_FILES['archivos']['tmp_name'] as $key => $tmp_name) {
        $nombre_original = $_FILES['archivos']['name'][$key];
        $nombre_servidor = uniqid() . "_" . basename($nombre_original);
        $tipo = $_FILES['archivos']['type'][$key];
        $tamaño = $_FILES['archivos']['size'][$key];
        $leido = 0;

        $ruta_destino = "archivos_enviados/" . $nombre_servidor;

        if (move_uploaded_file($tmp_name, $ruta_destino)) {
            $stmt = $conn->prepare("INSERT INTO envios (nombre_original, nombre_servidor, tipo, tamaño, de_area, para_area, subido_por, mensaje, leido, fecha_envio) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssss", $nombre_original, $nombre_servidor, $tipo, $tamaño, $de_area, $para_area, $subido_por, $mensaje, $leido, $fecha_envio);
            $stmt->execute();
            echo '<div class="alert alert-success">Archivo <strong>' . htmlspecialchars($nombre_original) . '</strong> enviado correctamente.</div>';
        } else {
            echo '<div class="alert alert-danger">Error al enviar <strong>' . htmlspecialchars($nombre_original) . '</strong>.</div>';
        }
    }

    // redirección dinámica según tipo de usuario
    $volver_url = "dashboard.php";
    if (isset($_SESSION['tipo_usuario'])) {
        if ($_SESSION['tipo_usuario'] === 'super') {
            $volver_url = "super_dashboard.php";
        } elseif ($_SESSION['tipo_usuario'] === 'privilegiado') {
            $volver_url = "privilegio_dashboard.php";
        }
    }

    echo '<a href="' . $volver_url . '" class="btn btn-primary mt-3">Regresar al Dashboard</a>';
    echo '</div></body></html>';

    exit(); // detenemos para no redirigir inmediatamente
}
?>
