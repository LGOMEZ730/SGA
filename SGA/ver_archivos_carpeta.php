<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

include 'conexion.php';

$carpeta_id = $_GET['id'] ?? null;

if (!$carpeta_id) {
    echo "Carpeta no especificada.";
    exit;
}

// obt info de la carpeta
$stmt = $conn->prepare("SELECT nombre FROM carpetas WHERE id = ?");
$stmt->bind_param("i", $carpeta_id);
$stmt->execute();
$result = $stmt->get_result();
$carpeta = $result->fetch_assoc();

if (!$carpeta) {
    echo "Carpeta no encontrada.";
    exit;
}

// get archivos asociados a la carpeta
$stmt_archivos = $conn->prepare("SELECT * FROM archivos WHERE carpeta_id = ?");
$stmt_archivos->bind_param("i", $carpeta_id);
$stmt_archivos->execute();
$result_archivos = $stmt_archivos->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Archivos en Carpeta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
        }

        .header {
            background-color: #1a73e8;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            padding: 30px;
        }

        .acciones {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
        }

        .acciones a {
            text-decoration: none;
            padding: 10px 15px;
            background-color: #1a73e8;
            color: white;
            border-radius: 6px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #f4f6f8;
        }

        tr:hover {
            background-color: #f9fbfc;
        }

        .mensaje {
            background-color: #e8f0fe;
            padding: 10px;
            border-left: 5px solid #1a73e8;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Archivos en la Carpeta: <?php echo htmlspecialchars($carpeta['nombre']); ?></h1>
    </div>

    <div class="container">
        <div class="acciones">
            <a href="ver_carpetas.php">⬅ Volver a Carpetas</a>
            <a href="subir_archivo_carpeta.php?id=<?php echo $carpeta_id; ?>">📤 Subir Archivo a esta Carpeta</a>
        </div>

        <?php if ($result_archivos->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Nombre del Archivo</th>
                    <th>Tipo</th>
                    <th>Tamaño (KB)</th>
                    <th>Fecha de Subida</th>
                    <th>Acciones</th>
                </tr>
                <?php while ($archivo = $result_archivos->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($archivo['nombre_original']); ?></td>
                        <td><?php echo htmlspecialchars($archivo['tipo']); ?></td>
                        <td><?php echo round($archivo['tamaño'] / 1024, 2); ?></td>
                        <td><?php echo $archivo['fecha_subida']; ?></td>
                        <td>
                            <a href="archivos_subidos/<?php echo urlencode($archivo['nombre_servidor']); ?>" target="_blank">Ver</a> |
                            <a href="archivos_subidos/<?php echo urlencode($archivo['nombre_servidor']); ?>" download>Descargar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <div class="mensaje">No hay archivos en esta carpeta.</div>
        <?php endif; ?>
    </div>
</body>
</html>
