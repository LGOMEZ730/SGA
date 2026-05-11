<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];
$carpeta_relativa = isset($_POST['ruta']) ? $_POST['ruta'] : '';
$directorio_base = "almacen_personal/$usuario";
$destino_carpeta = $directorio_base . ($carpeta_relativa ? "/$carpeta_relativa" : "");

if (!file_exists($destino_carpeta)) {
    mkdir($destino_carpeta, 0777, true);
}

// calc el espacio usado actualmente
function calcular_tamano($dir) {
    $tamano = 0;
    foreach (scandir($dir) as $archivo) {
        if ($archivo != "." && $archivo != "..") {
            $path = "$dir/$archivo";
            $tamano += is_file($path) ? filesize($path) : calcular_tamano($path);
        }
    }
    return $tamano;
}

$tamano_usado = calcular_tamano($directorio_base);
$limite = 2 * 1024 * 1024 * 1024; // 2 GB

if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
    $archivo_nombre = basename($_FILES['archivo']['name']);
    $archivo_temporal = $_FILES['archivo']['tmp_name'];
    $archivo_tamano = $_FILES['archivo']['size'];

    // verif si supera el límite total
    if ($tamano_usado + $archivo_tamano > $limite) {
        echo "<script>alert('¡Superas el límite de 2 GB de almacenamiento!'); window.history.back();</script>";
        exit();
    }

    // verificar si ya existe un archivo con el mismo nombre
    $destino_final = $destino_carpeta . '/' . $archivo_nombre;
    if (file_exists($destino_final)) {
        echo "<script>alert('Ya existe un archivo con ese nombre en la carpeta.'); window.history.back();</script>";
        exit();
    }

    // mover arcchivo
    if (move_uploaded_file($archivo_temporal, $destino_final)) {
        header("Location: almacen_personal.php?ruta=" . urlencode($carpeta_relativa));
        exit();
    } else {
        echo "<script>alert('Error al subir el archivo.'); window.history.back();</script>";
        exit();
    }
} else {
    echo "<script>alert('No se seleccionó ningún archivo o hubo un error.'); window.history.back();</script>";
    exit();
}
