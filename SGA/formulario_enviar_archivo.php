<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$areas = [
    'JEFE', 'SEGUNDO JEFE', 'PERSONAL', 'AYUDANTIA', 'LEGAJOS', 'COMUNICACIONES',
    'SAF', 'LOGÍSTICA', 'OPERACIONES', 'NÚCLEO', 'SANIDAD', 'ODONTOLOGÍA',
    'PSICOLOGÍA', 'VETERINARIA', 'MOTORIZADA'
];

$volver_url = "dashboard.php";
if (isset($_SESSION['tipo_usuario'])) {
    if ($_SESSION['tipo_usuario'] === 'super') {
        $volver_url = "super_dashboard.php";
    } elseif ($_SESSION['tipo_usuario'] === 'privilegiado') {
        $volver_url = "privilegio_dashboard.php";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Enviar Archivos</title>
    <link rel="icon" href="images/SGA.ICO" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #d6e0f0, #f9fafb);
            margin: 0;
            padding-bottom: 80px;
        }

        .navbar {
            background-color: #1a73e8;
        }

        .navbar-brand, .nav-link, .text-white {
            color: white !important;
        }

        .formulario {
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
            margin: 40px auto;
            padding: 35px 40px;
        }

        .formulario h2 {
            font-weight: 700;
            font-size: 1.9rem;
            text-align: center;
            margin-bottom: 30px;
            color: #1a73e8;
        }

        label {
            font-weight: 600;
            margin-top: 15px;
        }

        select, textarea, input[type="file"] {
            width: 100%;
            padding: 12px 15px;
            border-radius: 8px;
            border: 2px solid #ccc;
            margin-top: 5px;
            font-size: 1rem;
            background: #fafafa;
        }

        select:focus, textarea:focus, input[type="file"]:focus {
            border-color: #1a73e8;
            box-shadow: 0 0 8px rgba(26, 115, 232, 0.4);
            background: #fff;
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn-enviar {
            margin-top: 30px;
            background: linear-gradient(90deg, #1a73e8, #135abd);
            color: white;
            font-weight: 600;
            font-size: 1.15rem;
            border: none;
            border-radius: 10px;
            width: 100%;
            padding: 14px;
            box-shadow: 0 6px 15px rgba(26, 115, 232, 0.5);
            transition: background 0.3s ease;
        }

        .btn-enviar:hover {
            background: linear-gradient(90deg, #135abd, #0a3f92);
            box-shadow: 0 8px 20px rgba(13, 79, 146, 0.7);
        }

        .volver {
            text-align: center;
            margin-top: 25px;
        }

        .volver a {
            color: #1a73e8;
            font-weight: 600;
            text-decoration: none;
        }

        .volver a:hover {
            color: #135abd;
            text-decoration: underline;
        }

        .footer-espe {
            background-color: #1a73e8;
            color: white;
            text-align: center;
            font-weight: 600;
            padding: 16px 12px;
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            font-size: 14px;
            letter-spacing: 0.03em;
            box-shadow: 0 -3px 10px rgba(26, 115, 232, 0.6);
            z-index: 1000;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <span class="navbar-brand">📤 Envío de Archivos</span>
        <div class="d-flex ms-auto">
            <a href="<?= htmlspecialchars($volver_url) ?>" class="btn btn-outline-light">Volver al Panel</a>
        </div>
    </div>
</nav>

<div class="formulario" role="main">
    <h2>Enviar Archivos a otra Área</h2>

    <form action="enviar_archivo.php" method="POST" enctype="multipart/form-data">
        <label for="para_area">Área de destino:</label>
        <select name="para_area" id="para_area" required>
            <option value="" disabled selected>Seleccione un área</option>
            <?php
            foreach ($areas as $area) {
                if ($area !== $_SESSION['area']) {
                    echo "<option value=\"$area\">$area</option>";
                }
            }
            ?>
        </select>

        <label for="mensaje">Mensaje (opcional):</label>
        <textarea name="mensaje" id="mensaje" placeholder="Escriba un mensaje si lo desea..."></textarea>

        <label for="archivos">Seleccionar archivos (puede subir varios):</label>
        <input type="file" name="archivos[]" id="archivos" multiple required>

        <input type="submit" class="btn-enviar" value="Enviar Archivos">
    </form>

    <div class="volver">
        <a href="<?= htmlspecialchars($volver_url) ?>">← Volver al Panel</a>
    </div>
</div>

<footer class="footer-espe">
    Sistema de Gestión de Archivos - Grupo TIC - ESPEMOR 2025
</footer>

</body>
</html>
