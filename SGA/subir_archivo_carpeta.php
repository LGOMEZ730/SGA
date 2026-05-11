<?php
session_start();
if (!isset($_SESSION['usuario']) || !isset($_GET['carpeta_id'])) {
    header("Location: dashboard.php");
    exit();
}

include 'conexion.php';

$carpeta_id = intval($_GET['carpeta_id']);

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES['archivo'])) {
    $nombre_original = $_FILES['archivo']['name'];
    $nombre_temporal = $_FILES['archivo']['tmp_name'];
    $nombre_servidor = uniqid() . '_' . basename($nombre_original);
    $tipo = $_FILES['archivo']['type'];
    $tamaño = $_FILES['archivo']['size'];
    $ruta_destino = "archivos_carpeta/" . $nombre_servidor;

    if (move_uploaded_file($nombre_temporal, $ruta_destino)) {
        $stmt = $conn->prepare("INSERT INTO archivos (nombre_original, nombre_servidor, tipo, tamaño, carpeta_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssii", $nombre_original, $nombre_servidor, $tipo, $tamaño, $carpeta_id);
        $stmt->execute();
        header("Location: ver_archivos_carpeta.php?carpeta_id=$carpeta_id&msg=subido");
        exit();
    } else {
        $error = "No se pudo subir el archivo.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subir archivo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            padding: 30px;
        }
        .container {
            background: #fff;
            border-radius: 8px;
            max-width: 500px;
            margin: auto;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; }
        input[type="file"] {
            display: block;
            margin: 20px auto;
        }
        button {
            display: block;
            margin: auto;
            padding: 10px 20px;
            background-color: #1a73e8;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #1558b0;
        }
        .back {
            text-align: center;
            margin-top: 20px;
        }
        .back a {
            color: #1a73e8;
            text-decoration: none;
        }
        .error { color: red; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Subir archivo a la carpeta</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="archivo" required>
            <button type="submit">Subir Archivo</button>
        </form>
        <div class="back">
            <a href="ver_archivos_carpeta.php?carpeta_id=<?php echo $carpeta_id; ?>">Volver a la carpeta</a>
        </div>
    </div>
</body>
</html>
