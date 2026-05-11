<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario']) || !in_array($_SESSION['tipo_usuario'], ['super', 'privilegiado'])) {
    exit("No autorizado");
}

$usuario = $_SESSION['usuario'];
$anio = $_POST['anio'];
$mes = $_POST['mes'];
$tipo_archivo = $_POST['tipo'];

$meses = [
    "01" => "ENERO", "02" => "FEBRERO", "03" => "MARZO", "04" => "ABRIL",
    "05" => "MAYO", "06" => "JUNIO", "07" => "JULIO", "08" => "AGOSTO",
    "09" => "SEPTIEMBRE", "10" => "OCTUBRE", "11" => "NOVIEMBRE", "12" => "DICIEMBRE"
];

$mes_nombre = $meses[$mes];
$base_dir = "archivos_mtos/$anio/$mes_nombre/$tipo_archivo";

if (!file_exists($base_dir)) {
    mkdir($base_dir, 0777, true);
}

$total = count($_FILES['archivos']['name']);
$subidos = 0;

for ($i = 0; $i < $total; $i++) {
    if ($_FILES['archivos']['error'][$i] === 0) {
        $nombre_original = $_FILES['archivos']['name'][$i];
        $tmp = $_FILES['archivos']['tmp_name'][$i];
        $tipo = $_FILES['archivos']['type'][$i];
        $tamano = $_FILES['archivos']['size'][$i];

        $nombre_servidor = uniqid() . "_" . basename($nombre_original);
        $destino = "$base_dir/$nombre_servidor";

        if (move_uploaded_file($tmp, $destino)) {
            $stmt = $conn->prepare("INSERT INTO mtos_archivos (nombre_original, nombre_servidor, tipo, tamaño, subido_por, fecha_subida)
                VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("sssds", $nombre_original, $nombre_servidor, $tipo_archivo, $tamano, $usuario);
            $stmt->execute();
            $subidos++;
        }
    }
}

echo "$subidos archivo(s) subido(s) correctamente.";
?>
