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

$id = $_GET['id'];

$consulta = $conn->prepare("SELECT nombre_servidor, nombre_original FROM mtos_archivos WHERE id = ?");
$consulta->bind_param("i", $id);
$consulta->execute();
$resultado = $consulta->get_result();

if ($resultado->num_rows === 0) {
    echo "Archivo no encontrado en la base de datos.";
    exit;
}

$fila = $resultado->fetch_assoc();
$archivo = 'archivos_mtos/' . $fila['nombre_servidor'];

if (!file_exists($archivo)) {
    echo "Archivo no encontrado en el servidor: " . htmlspecialchars($archivo);
    exit;
}

// obt extensión real del archivo desde el nombre del archivo en el servidor
$extension = strtolower(pathinfo($fila['nombre_servidor'], PATHINFO_EXTENSION));

// veerif si la extensión es compatible
$extensiones_permitidas = ['msg', 'txt'];
if (!in_array($extension, $extensiones_permitidas)) {
    echo "Tipo de archivo no compatible con la previsualización.";
    exit;
}

// cargar contenido del archivo
$contenido = file_get_contents($archivo);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Previsualizar Archivo</title>
    <style>
        body {
            font-family: monospace;
            background-color: #f9f9f9;
            padding: 20px;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
    <h2>Contenido del archivo: <?= htmlspecialchars($fila['nombre_original']) ?></h2>
    <hr>
    <div><?= nl2br(htmlspecialchars($contenido)) ?></div>
</body>
</html>
