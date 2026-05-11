<?php
session_start();
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST["usuario"]);
    $contraseña = trim($_POST["contraseña"]);

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $datos = $resultado->fetch_assoc();

        if (password_verify($contraseña, $datos['contraseña'])) {

            // Guardar datos en la sesión
            $_SESSION['usuario'] = $datos['usuario'];
            $_SESSION['tipo_usuario'] = $datos['tipo_usuario'];
            $_SESSION['area'] = $datos['area'];
            $_SESSION['nombre'] = $datos['nombre'];

            // Redirigir según tipo de usuario
            if ($datos['tipo_usuario'] === 'super') {
                header("Location: super_dashboard.php");
            } elseif ($datos['tipo_usuario'] === 'privilegiado') {
                header("Location: privilegio_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit;
        } else {
            $mensaje = "❌ Contraseña incorrecta.";
        }
    } else {
        $mensaje = "❌ Usuario no encontrado.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta charset="UTF-8">
    <title>Iniciar Sesión - SGA</title>
      <link rel="icon" href="images/SGA.ICO" type="images/SGA.ICO">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e8f0fe;
            margin: 0;
            padding: 0;
        }

        .banner {
            background-color: #1a73e8;
            color: white;
            padding: 15px 30px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
        }

        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: calc(100vh - 60px); 
        }

        .login-box {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            color: #1a73e8;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-top: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #1a73e8;
            color: white;
            font-weight: bold;
            margin-top: 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background-color: #155ab6;
        }

        .mensaje {
            margin-top: 15px;
            text-align: center;
            color: red;
        }
    </style>
</head>
<body>

<div class="banner">
          <button type="button" class="btn btn-outline-info ms-2" data-bs-toggle="modal" data-bs-target="#infoModal" title="Información del sistema">
    ℹ️Sistema de Gestión de Archivos - ESPEMOR
</button>

</div>

<div class="login-container">
    <div class="login-box">
        <div style="text-align: center;">
            <img src="SGA.gif" alt="SGI" width="140" height="140">
        </div>
        <h2>Ingreso al Sistema</h2>
        
        <form method="POST">
            <label>Usuario:</label>
            <input type="text" name="usuario" required>

            <label>Contraseña:</label>
            <input type="password" name="contraseña" required>

            <button type="submit">Ingresar</button>
        </form>

        <?php if ($mensaje): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>
    </div>
        <body style="display: flex; flex-direction: column; min-height: 100vh;">
</div>
  <?php include 'footer.php'; ?>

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
<!-- Modal de Información del Sistema -->
<div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-primary">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="infoModalLabel">Información del Sistema</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body text-dark">
        <pre class="mb-0" style="white-space: pre-wrap; font-family: 'Segoe UI', sans-serif;">
----------------------------------------------------------
Sistema de Gestión de Archivos
Desarrollado por Luca Emmanuel Gomez (G-TICOM E39)
----------------------------------------------------------
Herramientas utilizadas:
HTML5
CSS
JavaScript
MySQL
XAMPP
__________________________________________________________
Última versión estable: 1.0.0
        </pre>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
