<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];
$ruta = isset($_GET['ruta']) ? $_GET['ruta'] : '';
$elemento = isset($_GET['elemento']) ? $_GET['elemento'] : '';

$base = "almacen_personal/$usuario";
$directorio = $base . ($ruta ? "/$ruta" : '');
$objetivo = $directorio . '/' . $elemento;

// seguridad: evitar path traversal
if (strpos(realpath($objetivo), realpath($base)) !== 0) {
    die("Acceso no autorizado.");
}

// func recursiva para eliminar carpeta con todo su contenido
function eliminarCarpeta($ruta) {
    if (!is_dir($ruta)) return;

    $archivos = scandir($ruta);
    foreach ($archivos as $archivo) {
        if ($archivo === '.' || $archivo === '..') continue;
        $ruta_completa = $ruta . '/' . $archivo;
        if (is_dir($ruta_completa)) {
            eliminarCarpeta($ruta_completa); // Recursion
        } else {
            unlink($ruta_completa); // Archivo
        }
    }
    rmdir($ruta); // carpeta vacía
}

if (is_dir($objetivo)) {
    eliminarCarpeta($objetivo);
} elseif (is_file($objetivo)) {
    unlink($objetivo);
}

header("Location: almacen_personal.php?ruta=" . urlencode($ruta));
exit();
