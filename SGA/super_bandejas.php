<?php
session_start();

if (!isset($_SESSION["usuario"]) || $_SESSION["usuario"] !== "ADMIN.ESPE") {
    echo "Acceso denegado.";
    exit;
}

include("conexion.php");

$areas = [
    'JEFE', 'SEGUNDO JEFE', 'PERSONAL', 'AYUDANTIA', 'LEGAJOS', 'COMUNICACIONES',
    'SAF', 'LOGÍSTICA', 'OPERACIONES', 'NÚCLEO', 'SANIDAD', 'ODONTOLOGÍA',
    'PSICOLOGÍA', 'VETERINARIA', 'MOTORIZADA'
];

$areaSeleccionada = $_POST['area'] ?? ($_GET['area'] ?? null);
$mensaje = "";

// ELIMINACIÓN DE ARCHIVO
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["eliminar_id"])) {
    $idEliminar = $_POST["eliminar_id"];

    $stmt = $conn->prepare("SELECT nombre_servidor FROM envios WHERE id = ?");
    $stmt->bind_param("i", $idEliminar);
    $stmt->execute();
    $stmt->bind_result($nombre_servidor);
    if ($stmt->fetch()) {
        $archivo_path = "archivos_mtos/" . $nombre_servidor;
        if (file_exists($archivo_path)) {
            unlink($archivo_path);
        }
    }
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM envios WHERE id = ?");
    $stmt->bind_param("i", $idEliminar);
    $stmt->execute();
    $stmt->close();

    $mensaje = "Archivo eliminado correctamente.";
}

$resultado = [];
if ($areaSeleccionada) {
    $stmt = $conn->prepare("SELECT * FROM envios WHERE para_area = ? ORDER BY fecha_envio DESC");
    $stmt->bind_param("s", $areaSeleccionada);
    $stmt->execute();
    $resultado = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrador de Bandejas por Área</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; margin: 0; }
        header {
            background-color: #1a73e8;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .container { padding: 20px; }
        .form-area {
            margin-bottom: 20px;
        }
        select {
            padding: 8px;
            font-size: 16px;
            border-radius: 5px;
        }
        button {
            padding: 8px 16px;
            background-color: #1a73e8;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 10px;
        }
        .btn {
            padding: 6px 10px;
            background-color: #1a73e8;
            color: white;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            margin-right: 5px;
        }
        .btn:hover {
            background-color: #0b5ed7;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #e1eaff;
        }
        .mensaje {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 15px;
            border-left: 5px solid #28a745;
            border-radius: 4px;
        }
    </style>
</head>
<body>
<header>
    <h2>Administrador de Bandejas por Área</h2>
    <a class="btn" href="super_dashboard.php">Volver al Panel</a>
</header>

<div class="container">
    <?php if ($mensaje): ?>
        <div class="mensaje"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <form method="POST" class="form-area">
        <label for="area">Seleccionar área:</label>
        <select name="area" id="area" required>
            <option value="">-- Selecciona un área --</option>
            <?php foreach ($areas as $area): ?>
                <option value="<?php echo $area; ?>" <?php if ($area === $areaSeleccionada) echo "selected"; ?>>
                    <?php echo $area; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Ver Bandeja</button>
    </form>

    <?php if ($areaSeleccionada): ?>
        <h3>Bandeja de entrada de: <?php echo htmlspecialchars($areaSeleccionada); ?></h3>
        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Nombre del archivo</th>
                        <th>Tipo</th>
                        <th>Tamaño (KB)</th>
                        <th>De Área</th>
                        <th>Mensaje</th>
                        <th>Fecha de Envío</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($fila["nombre_original"]); ?></td>
                            <td><?php echo htmlspecialchars($fila["tipo"]); ?></td>
                            <td><?php echo round($fila["tamaño"] / 1024, 2); ?></td>
                            <td><?php echo htmlspecialchars($fila["de_area"]); ?></td>
                            <td><?php echo htmlspecialchars($fila["mensaje"]); ?></td>
                            <td><?php echo htmlspecialchars($fila["fecha_envio"]); ?></td>
                            <td>
                                <a class="btn" href="archivos_mtos/<?php echo urlencode($fila['nombre_servidor']); ?>" download>Descargar</a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas eliminar este archivo?');">
                                    <input type="hidden" name="eliminar_id" value="<?php echo $fila['id']; ?>">
                                    <input type="hidden" name="area" value="<?php echo $areaSeleccionada; ?>">
                                    <button type="submit" class="btn" style="background-color: red;">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No hay archivos en esta bandeja.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>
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
</body>
</html>
