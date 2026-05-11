<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    echo "Acceso denegado.";
    exit;
}

include("conexion.php");

$usuario = $_SESSION["usuario"];
$tipo_usuario = $_SESSION["tipo_usuario"];
$area_usuario = $_SESSION["area"];

// manejo de eliminación múltiple
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar']) && isset($_POST['seleccionados'])) {
    $ids = $_POST['seleccionados'];
    foreach ($ids as $id) {
        if ($tipo_usuario === 'simple') {
            $stmt = $conn->prepare("SELECT * FROM envios WHERE id = ? AND (subido_por = ? OR para_area = ?)");
            $stmt->bind_param("iss", $id, $usuario, $area_usuario);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->num_rows > 0) {
                $conn->query("DELETE FROM envios WHERE id = $id");
            }
        } else {
            $conn->query("DELETE FROM envios WHERE id = $id");
        }
    }
}

// procesar filtros
$filtro_area_origen = $_GET['de_area'] ?? '';
$filtro_area_destino = $_GET['para_area'] ?? '';
$filtro_archivo = $_GET['archivo'] ?? '';
$filtro_fecha_inicio = $_GET['fecha_inicio'] ?? '';
$filtro_fecha_fin = $_GET['fecha_fin'] ?? '';

$condiciones = [];
$parametros = [];
$tipos = "";

// uusuario simple solo ve su propia actividad
if ($tipo_usuario === 'simple') {
    $condiciones[] = "(subido_por = ? OR para_area = ?)";
    $parametros[] = $usuario;
    $parametros[] = $area_usuario;
    $tipos .= "ss";
}

if (!empty($filtro_area_origen)) {
    $condiciones[] = "de_area = ?";
    $parametros[] = $filtro_area_origen;
    $tipos .= "s";
}
if (!empty($filtro_area_destino)) {
    $condiciones[] = "para_area = ?";
    $parametros[] = $filtro_area_destino;
    $tipos .= "s";
}
if (!empty($filtro_archivo)) {
    $condiciones[] = "nombre_original LIKE ?";
    $parametros[] = "%" . $filtro_archivo . "%";
    $tipos .= "s";
}
if (!empty($filtro_fecha_inicio) && !empty($filtro_fecha_fin)) {
    $condiciones[] = "fecha_envio BETWEEN ? AND ?";
    $parametros[] = $filtro_fecha_inicio . " 00:00:00";
    $parametros[] = $filtro_fecha_fin . " 23:59:59";
    $tipos .= "ss";
}

$sql = "SELECT * FROM envios";
if (!empty($condiciones)) {
    $sql .= " WHERE " . implode(" AND ", $condiciones);
}
$sql .= " ORDER BY fecha_envio DESC";

$stmt = $conn->prepare($sql);
if (!empty($parametros)) {
    $stmt->bind_param($tipos, ...$parametros);
}
$stmt->execute();
$resultado = $stmt->get_result();
$registros = $resultado->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// determina panel correcto
if ($tipo_usuario === "super") {
    $panel_destino = "super_dashboard.php";
} elseif ($tipo_usuario === "privilegiado") {
    $panel_destino = "privilegio_dashboard.php";
} else {
    $panel_destino = "dashboard.php";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Movimientos</title>
     <link rel="icon" href="images/SGA.ICO" type="images/SGA.ICO">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; }
        header { background-color: #1a73e8; color: white; padding: 15px; text-align: center; }
        .container { padding: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ccc; }
        form.filtros input, form.filtros select { margin: 5px; padding: 5px; }
        .btn, button { background: #1a73e8; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; }
        .btn:hover { background-color: #0b5ed7; }
        .volver { display: inline-block; margin-top: 20px; text-decoration: none; }
    </style>
</head>
<body>
<header>
    <h2>Historial de Movimientos</h2>
     
</header>
<div class="container">
    <form class="filtros" method="GET">
        <label>Área origen:</label>
        <select name="de_area">
            <option value="">Todas</option>
            <?php
            $areas = ['JEFE', 'SEGUNDO JEFE', 'PERSONAL', 'AYUDANTIA', 'LEGAJOS', 'COMUNICACIONES', 'SAF', 'LOGÍSTICA', 'OPERACIONES', 'NÚCLEO', 'SANIDAD', 'ODONTOLOGÍA', 'PSICOLOGÍA', 'VETERINARIA', 'MOTORIZADA'];
            foreach ($areas as $area) {
                echo "<option value='$area'" . ($filtro_area_origen == $area ? " selected" : "") . ">$area</option>";
            }
            ?>
        </select>

        <label>Área destino:</label>
        <select name="para_area">
            <option value="">Todas</option>
            <?php
            foreach ($areas as $area) {
                echo "<option value='$area'" . ($filtro_area_destino == $area ? " selected" : "") . ">$area</option>";
            }
            ?>
        </select>

        <label>Archivo:</label>
        <input type="text" name="archivo" value="<?php echo htmlspecialchars($filtro_archivo); ?>">

        <label>Desde:</label>
        <input type="date" name="fecha_inicio" value="<?php echo htmlspecialchars($filtro_fecha_inicio); ?>">

        <label>Hasta:</label>
        <input type="date" name="fecha_fin" value="<?php echo htmlspecialchars($filtro_fecha_fin); ?>">

        <button type="submit">Filtrar</button>
    </form>

    <form method="POST">
        <table>
            <thead>
                <tr>
                    <th><input type="checkbox" id="checkAll" onclick="toggleChecks(this)"></th>
                    <th>Archivo</th>
                    <th>De</th>
                    <th>Para</th>
                    <th>Usuario</th>
                    <th>Mensaje</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $reg): ?>
                    <tr>
                        <td><input type="checkbox" name="seleccionados[]" value="<?php echo $reg['id']; ?>"></td>
                        <td><?php echo htmlspecialchars($reg['nombre_original']); ?></td>
                        <td><?php echo htmlspecialchars($reg['de_area']); ?></td>
                        <td><?php echo htmlspecialchars($reg['para_area']); ?></td>
                        <td><?php echo htmlspecialchars($reg['subido_por']); ?></td>
                        <td><?php echo htmlspecialchars($reg['mensaje']); ?></td>
                        <td><?php echo htmlspecialchars($reg['fecha_envio']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button type="submit" name="eliminar" onclick="return confirm('¿Eliminar los registros seleccionados?')">🗑️ Eliminar seleccionados</button>
    </form>

    <a class="btn volver" href="<?php echo $panel_destino; ?>">← Volver al Panel</a>
              <body style="display: flex; flex-direction: column; min-height: 100vh;">
</div>

<script>
    function toggleChecks(source) {
        const checkboxes = document.querySelectorAll('input[type="checkbox"][name="seleccionados[]"]');
        checkboxes.forEach(cb => cb.checked = source.checked);
    }
</script>
<footer class="footer-espe">
    Sistema de Gestión de Archivos - Grupo Tecnologías de la Información y Comunicaciones - ESPEMOR 2025
</footer>

<style>
    .footer-espe {
        background-color: #1a73e8;
        color: white;
        text-align: center;
        font-weight: bold;
        padding: 15px 10px;
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        font-size: 14px;
    }

    body {
        padding-bottom: 60px; /* espacio para el footer */
    }
</style>
  <?php include 'footer.php'; ?>
</body>
</html>
