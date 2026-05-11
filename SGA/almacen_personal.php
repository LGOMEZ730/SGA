<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

require_once 'conexion.php';

$usuario = $_SESSION['usuario'];
$nombre = $_SESSION['nombre'];
$carpeta_actual = isset($_GET['ruta']) ? $_GET['ruta'] : ''; // ruta relativa dentro del almacenamiento

$directorio_base = "almacen_personal/$usuario";
$ruta_completa = $directorio_base . ($carpeta_actual ? "/$carpeta_actual" : "");

if (!file_exists($ruta_completa)) {
    mkdir($ruta_completa, 0777, true);
}

// Calcular almacenamiento usado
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
$porcentaje = min(100, ($tamano_usado / $limite) * 100);

function formato_tamano($bytes) {
    $units = ['B','KB','MB','GB','TB'];
    $i = 0;
    while ($bytes >= 1024 && $i < count($units)-1) {
        $bytes /= 1024;
        $i++;
    }
    return round($bytes, 2) . ' ' . $units[$i];
}

// archivos y carpetas actuales
$contenido = array_diff(scandir($ruta_completa), ['.', '..']);
$contenido = array_values($contenido);

// ruta del dashboard según tipo de usuario
$tipo = strtolower($_SESSION['tipo_usuario']);
$dashboard_url = ($tipo === 'super') ? 'super_dashboard.php' : (($tipo === 'privilegiado') ? 'dashboard.php' : 'dashboard_simple.php');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <meta charset="UTF-8">
    <title>Almacén Personal</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #1a73e8;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .barra-almacenamiento {
            width: 40%;
            background-color: #ddd;
            border-radius: 10px;
            overflow: hidden;
            height: 20px;
        }

        .barra-uso {
            height: 100%;
            background-color: #4caf50;
            width: <?= $porcentaje ?>%;
        }

        .contenido {
            display: flex;
            padding: 20px;
        }

        .principal {
            flex: 3;
            margin-right: 20px;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }

        .lateral {
            flex: 1;
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            max-height: 500px;
            overflow-y: auto;
        }

        .botones {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .botones button {
            padding: 10px;
            background: #1a73e8;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .cuadro-archivos {
            border: 2px dashed #aaa;
            padding: 20px;
            min-height: 200px;
            text-align: center;
            transition: 0.3s;
        }

        .cuadro-archivos.dragover {
            background-color: #f0f8ff;
        }

  .item {
    margin: 10px 0;
    display: flex;
    align-items: center;
    gap: 8px;
}


        .item a {
            text-decoration: none;
            color: #333;
            margin-right: 10px;
        }

        .acciones {
            display: flex;
            gap: 10px;
        }

        .acciones button {
            padding: 5px 8px;
            font-size: 12px;
            background: #007bff;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
        }

        .acciones button:hover {
            background-color: #0056b3;
        }

        .mensaje {
            color: gray;
            font-style: italic;
        }

        .indice-archivos {
            font-size: 14px;
        }

        .indice-archivos div {
            margin-bottom: 8px;
        }

        .volver-btn, .boton-volver {
            margin-top: 10px;
            display: inline-block;
            color: #1a73e8;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="header">
    <div><strong>Almacén personal de:</strong> <?= htmlspecialchars($nombre) ?></div>
    <div class="barra-almacenamiento" title="<?= formato_tamano($tamano_usado) ?> / 2 GB">
        <div class="barra-uso"></div>
    </div>
</div>

<div class="contenido">
    <div class="principal">
        <div class="botones">
            <button onclick="document.getElementById('inputArchivo').click()">Subir archivo</button>
            <button onclick="crearCarpeta()">Crear carpeta</button>
            <?php if ($carpeta_actual): ?>
                <button onclick="window.location.href='almacen_personal.php?ruta=<?= urlencode(dirname($carpeta_actual)) ?>'">⬅ Atrás</button>
            <?php endif; ?>
        </div>

        <form id="formSubida" method="POST" action="subir_archivo_personal.php" enctype="multipart/form-data" style="display:none;">
            <input type="file" name="archivo" id="inputArchivo" onchange="document.getElementById('formSubida').submit()">
            <input type="hidden" name="ruta" value="<?= htmlspecialchars($carpeta_actual) ?>">
        </form>

<div class="cuadro-archivos" id="dropArea">
    <?php if (empty($contenido)): ?>
        <div class="mensaje">No has guardado ningún archivo aún.</div>
    <?php else: ?>
        <?php
        function iconoArchivo($nombre) {
            $ext = pathinfo($nombre, PATHINFO_EXTENSION);
            switch (strtolower($ext)) {
                case 'pdf':
                    return '<i class="fas fa-file-pdf text-danger"></i>';
                case 'doc':
                case 'docx':
                    return '<i class="fas fa-file-word text-primary"></i>';
                case 'xls':
                case 'xlsx':
                    return '<i class="fas fa-file-excel text-success"></i>';
                case 'jpg':
                case 'jpeg':
                case 'png':
                case 'gif':
                    return '<i class="fas fa-file-image text-info"></i>';
                case 'zip':
                case 'rar':
                    return '<i class="fas fa-file-archive text-warning"></i>';
                case 'mp4':
                case 'mov':
                case 'avi':
                    return '<i class="fas fa-file-video text-secondary"></i>';
                default:
                    return '<i class="fas fa-file text-secondary"></i>';
            }
        }
        ?>
        <?php foreach ($contenido as $item): ?>
            <div class="item">
                <?php
                $item_path = $ruta_completa . "/" . $item;
                $es_carpeta = is_dir($item_path);
                $item_url = trim($carpeta_actual . '/' . $item, '/');
                ?>
                <?php if ($es_carpeta): ?>
                    <i class="fas fa-folder text-warning"></i>
                    <a href="almacen_personal.php?ruta=<?= urlencode($item_url) ?>"><?= htmlspecialchars($item) ?></a>
                <?php else: ?>
                    <?= iconoArchivo($item); ?>
                    <?= htmlspecialchars($item) ?>
                    <div class="acciones">
                        <button onclick="descargarArchivo('<?= htmlspecialchars($item, ENT_QUOTES) ?>')">Descargar</button>
                        <button onclick="enviarArchivo('<?= htmlspecialchars($item, ENT_QUOTES) ?>')">Enviar</button>
                        <button style="background-color: red;" onclick="eliminarElemento('<?= htmlspecialchars($item, ENT_QUOTES) ?>')">Eliminar</button>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

        <a href="<?= $dashboard_url ?>" class="boton-volver">⬅ Volver al Dashboard</a>
    </div>

    <div class="lateral">
        <h4>Archivos actuales</h4>
        <div class="indice-archivos">
            <?php

foreach ($contenido as $item) {
    if (!is_dir("$ruta_completa/$item")) {
        echo "<div>" . iconoArchivo($item) . " " . htmlspecialchars($item) . "</div>";
    }
}
?>

            
        </div>
    </div>
        <body style="display: flex; flex-direction: column; min-height: 100vh;">
</div>

<script>
    // Drag & Drop
    const dropArea = document.getElementById('dropArea');
    dropArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropArea.classList.add('dragover');
    });
    dropArea.addEventListener('dragleave', () => {
        dropArea.classList.remove('dragover');
    });
    dropArea.addEventListener('drop', (e) => {
        e.preventDefault();
        dropArea.classList.remove('dragover');
        const archivo = e.dataTransfer.files[0];
        const input = document.getElementById('inputArchivo');
        input.files = e.dataTransfer.files;
        document.getElementById('formSubida').submit();
    });

    function crearCarpeta() {
        const nombre = prompt("Nombre de la nueva carpeta:");
        if (nombre) {
            window.location.href = "crear_carpeta.php?ruta=<?= urlencode($carpeta_actual) ?>&nombre=" + encodeURIComponent(nombre);
        }
    }

    function descargarArchivo(nombreArchivo) {
        window.location.href = "descargar_archivo.php?ruta=<?= urlencode($carpeta_actual) ?>&archivo=" + encodeURIComponent(nombreArchivo);
    }

    function enviarArchivo(nombreArchivo) {
        window.location.href = "formulario_enviar_archivo.php?modo=almacen&ruta=<?= urlencode($carpeta_actual) ?>&archivo=" + encodeURIComponent(nombreArchivo);
    }

    function eliminarElemento(nombre) {
        if (confirm("¿Estás seguro de que deseas eliminar '" + nombre + "'?")) {
            window.location.href = "eliminar_elemento.php?ruta=<?= urlencode($carpeta_actual) ?>&elemento=" + encodeURIComponent(nombre);
        }
    }
</script>

<?php include 'footer.php'; ?>
</body>
</html>
