<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];
$ruta = isset($_GET['ruta']) ? $_GET['ruta'] : '';
$nombre = isset($_GET['nombre']) ? trim($_GET['nombre']) : '';

// validar nombre
if ($nombre === '' || preg_match('/[<>:"\/\\|?*]/', $nombre)) {
    echo "Nombre de carpeta no válido.";
    exit();
}

// ruta completa nuev carpeta
$directorio_base = "almacen_personal/$usuario";
$ruta_completa = $directorio_base . ($ruta ? "/$ruta" : "");
$nueva_carpeta = $ruta_completa . "/" . $nombre;

// crear carpeta si no existe
if (!file_exists($nueva_carpeta)) {
    if (!mkdir($nueva_carpeta, 0777, true)) {
        echo "No se pudo crear la carpeta.";
        exit();
    }
}

// redireccionar de vuelta al almacenamiento personal
$redireccion = "almacen_personal.php";
if ($ruta) {
    $redireccion .= "?ruta=" . urlencode($ruta);
}
header("Location: $redireccion");
exit();
