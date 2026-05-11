<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
$nombre = $_SESSION['nombre'];
$tipo_usuario = $_SESSION['tipo_usuario'];
$area = $_SESSION['area'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cargar MTO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; font-family: Arial, sans-serif; }
        .container { margin-top: 40px; }
        header { background-color: #1a73e8; color: white; padding: 15px; text-align: center; }
        footer { background-color: #1a73e8; color: white; padding: 10px; text-align: center; position: fixed; bottom: 0; width: 100%; }
        .form-section { background-color: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<header>
    <h2>Cargar MTO</h2>
</header>

<div class="container">
    <div class="form-section">
        <form action="subir_mtos.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="archivo" class="form-label">Seleccionar archivo MTO:</label>
                <input type="file" name="archivo" id="archivo" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="anio" class="form-label">Año:</label>
                <select name="anio" id="anio" class="form-select" required>
                    <?php
                    $actual = date("Y");
                    for ($i = 2020; $i <= 2030; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo:</label>
                <select name="tipo" id="tipo" class="form-select" required>
                    <option value="rx">RX - Recibido</option>
                    <option value="tx">TX - Transmitido</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Subir Archivo</button>
            <a href="dashboard.php" class="btn btn-secondary">Volver</a>
        </form>
    </div>
</div>

<footer>
    Sistema de Gestión de Archivos - Grupo TIC - ESPEMOR 2025
</footer>

</body>
</html>
