<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

include 'conexion.php';

$area_usuario = $_SESSION['area'];
$carpeta_padre = isset($_GET['padre']) ? intval($_GET['padre']) : null;

$sql = "SELECT * FROM carpetas WHERE area = ? AND subcarpeta_de " . ($carpeta_padre ? "= ?" : "IS NULL");
$stmt = $carpeta_padre ? $conn->prepare($sql) : $conn->prepare("SELECT * FROM carpetas WHERE area = ? AND subcarpeta_de IS NULL");
if ($carpeta_padre) {
    $stmt->bind_param("si", $area_usuario, $carpeta_padre);
} else {
    $stmt->bind_param("s", $area_usuario);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Carpetas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f5;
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

        .carpeta {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .acciones button {
            margin-left: 8px;
            padding: 5px 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .acciones button.ver {
            background-color: #4285f4;
            color: white;
        }

        .acciones button.renombrar {
            background-color: #fbbc05;
            color: white;
        }

        .acciones button.eliminar {
            background-color: #ea4335;
            color: white;
        }

        .nuevo {
            margin-bottom: 20px;
        }

        .nuevo input[type="text"] {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
            width: 250px;
        }

        .nuevo button {
            padding: 8px 12px;
            margin-left: 10px;
            background-color: #1a73e8;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .titulo {
            font-size: 20px;
            font-weight: bold;
        }
    </style>

    <script>
        function renombrar(id) {
            const nuevoNombre = prompt("Nuevo nombre para la carpeta:");
            if (nuevoNombre) {
                window.location.href = "renombrar_carpeta.php?id=" + id + "&nuevo_nombre=" + encodeURIComponent(nuevoNombre);
            }
        }

        function eliminar(id) {
            if (confirm("¿Seguro que deseas eliminar esta carpeta?")) {
                window.location.href = "eliminar_carpeta.php?id=" + id;
            }
        }
    </script>
</head>
<body>
    <div class="header">
        <h1>Gestión de Carpetas - Área: <?php echo htmlspecialchars($area_usuario); ?></h1>
    </div>

    <div class="container">
        <div class="nuevo">
            <form action="crear_carpeta.php" method="POST">
                <input type="text" name="nombre" placeholder="Nueva carpeta..." required>
                <input type="hidden" name="area" value="<?php echo $area_usuario; ?>">
                <?php if ($carpeta_padre): ?>
                    <input type="hidden" name="subcarpeta_de" value="<?php echo $carpeta_padre; ?>">
                <?php endif; ?>
                <button type="submit">➕ Crear Carpeta</button>
            </form>
        </div>

        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="carpeta">
                <div class="titulo">📁 <?php echo htmlspecialchars($row['nombre']); ?></div>
                <div class="acciones">
                    <button class="ver" onclick="window.location.href='ver_archivos_carpeta.php?id=<?php echo $row['id']; ?>'">Ver Archivos</button>
                    <button class="ver" onclick="window.location.href='ver_carpetas.php?padre=<?php echo $row['id']; ?>'">Subcarpetas</button>
                    <button class="renombrar" onclick="renombrar(<?php echo $row['id']; ?>)">Renombrar</button>
                    <button class="eliminar" onclick="eliminar(<?php echo $row['id']; ?>)">Eliminar</button>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
