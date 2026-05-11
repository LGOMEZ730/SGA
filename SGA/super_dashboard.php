<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['tipo_usuario'] !== 'super') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>SGA - Super Usuario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f4f4f4; }
    .navbar { background-color: #1a73e8; }
    .navbar-brand, .nav-link, .text-white { color: white !important; }
    .section-link { text-align: center; padding: 30px; background: white; border-radius: 8px; transition: 0.3s; }
    .section-link:hover { background-color: #e8f0fe; transform: scale(1.02); }
    .footer { background-color: #333; color: white; text-align: center; padding: 10px; margin-top: 40px; }
    .grid-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px; }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <span class="navbar-brand">📁 Sistema de Gestión de Archivos - Super Usuario</span>
      <div class="d-flex ms-auto">
        <a href="logout.php" class="btn btn-outline-light">Cerrar sesión</a>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    <h4 class="text-center">Bienvenido, <?= $_SESSION['usuario'] ?> (Área: <?= $_SESSION['area'] ?>)</h4>

    <div class="grid-container">
      <a href="formulario_enviar_archivo.php" class="section-link btn btn-outline-primary">📤 Enviar Archivos</a>
            <a href="buzon_entrada.php" class="section-link btn btn-outline-info">📥 Buzón de Entrada</a>
                 <a href="ver_mtos.php" class="section-link btn btn-outline-danger">📁 Gestionar Base MTOS</a>
  

      <a href="ver_historial.php" class="section-link btn btn-outline-warning">📑 Historial</a>
 
 
      <a href="gestion_usuarios.php" class="section-link btn btn-outline-primary">👥 Gestión de Usuarios</a>
<body style="display: flex; flex-direction: column; min-height: 100vh;">
    </div>
  </div>


  <?php include 'footer.php'; ?>

</body>
</html>
