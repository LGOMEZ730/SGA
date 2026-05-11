<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}

$tipo = $_SESSION['tipo_usuario'];
$baseDir = 'archivos_mtos';
$path = $_GET['ruta'] ?? '';

// seg de ruta
$full = realpath($baseDir . '/' . $path);
if (!$full || strpos($full, realpath($baseDir)) !== 0) {
    die("Acceso no permitido.");
}

// elimina
if (isset($_GET['eliminar']) && in_array($tipo, ['super', 'privilegiado'])) {
    $elim = basename($_GET['eliminar']);
    $target = $full . '/' . $elim;
    if (file_exists($target)) {
        if (is_file($target)) unlink($target);
        elseif (is_dir($target)) {
            $it = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($target, FilesystemIterator::SKIP_DOTS),
                RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($it as $f) { $f->isDir() ? rmdir($f) : unlink($f); }
            rmdir($target);
        }
    }
    header("Location: ver_mtos.php?ruta=" . urlencode($path));
    exit;
}

$res = $conn->query("SELECT * FROM mtos_archivos ORDER BY fecha_subida DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ver MTOs</title>
  <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: Arial; background: #f1f3f6; }
    header { background: #1a73e8; color: white; padding: 15px; text-align: center; }
    .container { margin: 30px; }
    .box { background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 30px; }

    /* expl de carpetas y archivos: tamaño fijo */
    .explorador-contenedor {
      height: 400px;
      overflow-y: auto;
      border: 1px solid #ccc;
      padding: 10px;
      background: #fafafa;
    }

    .item {
      padding: 8px;
      border-bottom: 1px solid #ddd;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .buscador-archivos {
      margin-bottom: 10px;
    }

    /* tabka de archivos cargados: área visible fija */
    .tabla-contenedor {
      max-height: 400px;
      overflow-y: auto;
    }

    /* forzar la tabla completa a ocupar altura mínima */
    #tabla tbody {
      min-height: 300px;
      display: block;
      overflow-y: auto;
    }

    #tabla thead, #tabla tbody tr {
      display: table;
      width: 100%;
      table-layout: fixed;
    }

    /* opcion para mantener las columnas bien alineadas */
    #tabla th, #tabla td {
      word-wrap: break-word;
    }
  </style>
</head>
<body>
<header><h2>Gestión de Archivos MTOS</h2></header>
<div class="container">

  <!-- Botones superiores -->
  <div class="d-flex justify-content-start align-items-center gap-2 mb-3">
    <?php
      $back = $path ? dirname($path) : '';
      echo '<a href="ver_mtos.php?ruta='.urlencode($back).'" class="btn btn-secondary">⬅ Volver carpeta</a>';
      echo '<a href="'.($tipo === 'super' ? 'super_dashboard.php' : 'privilegio_dashboard.php').'" class="btn btn-outline-dark">← Volver al Dashboard</a>';
    ?>
    <?php if (in_array($tipo, ['super', 'privilegiado'])): ?>
      <a href="subir_mtos.php" class="btn btn-success ms-auto">📤 Subir MTOs</a>
    <?php endif; ?>
  </div>

  <!-- Explorador de carpetas -->
  <div class="box">
    <input type="text" class="form-control buscador-archivos" placeholder="🔍 Buscar carpeta o archivo..." id="busqueda">
    <div class="explorador-contenedor" id="contenedor-items">
      <?php
        $items = scandir($full);
        foreach ($items as $it) if ($it !== '.' && $it !== '..') {
          $rp = "$full/$it";
          echo '<div class="item">';
          if (is_dir($rp)) {
            echo '<div class="nombre-item">📁 <a href="ver_mtos.php?ruta='.urlencode(trim($path.'/'.$it,'/')).'">'.htmlspecialchars($it).'</a></div>';
          } else {
            echo '<div class="nombre-item">📄 '.htmlspecialchars($it).'</div>';
          }
          echo '<div>';
          if (is_file($rp)) {
            echo '<a href="'.htmlspecialchars("$baseDir/$path/$it").'" download class="btn btn-sm btn-primary">Descargar</a>';
          }
          if (in_array($tipo, ['super', 'privilegiado'])) {
            echo ' <a href="ver_mtos.php?ruta='.urlencode($path).'&eliminar='.urlencode($it).'" class="btn btn-sm btn-danger" onclick="return confirm(\'¿Eliminar?\')">❌</a>';
          }
          echo '</div></div>';
        }
      ?>
    </div>
  </div>

  <!-- Tabla de archivos en base de datos -->
  <div class="box tabla-contenedor">
    <table id="tabla" class="display table table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Archivo</th>
          <th>Tipo</th>
          <th>Tamaño (KB)</th>
          <th>Subido por</th>
          <th>Fecha</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($r = $res->fetch_assoc()): ?>
          <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['nombre_original']) ?></td>
            <td><?= htmlspecialchars(strtoupper($r['tipo'])) ?></td>
            <td><?= round($r['tamaño']/1024,2) ?></td>
            <td><?= htmlspecialchars($r['subido_por']) ?></td>
            <td><?= $r['fecha_subida'] ?></td>
            <td>
              <a href="previsualizar_archivo.php?id=<?= $r['id'] ?>" target="_blank" class="btn btn-sm btn-success">Ver</a>
              <a href="descargar_archivo.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-primary">Descargar</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
      <body style="display: flex; flex-direction: column; min-height: 100vh;">
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
  $('#tabla').DataTable({
    language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" },
    scrollY: "300px",
    scrollCollapse: true,
    paging: false
  });

  // Buscador para explorador
  $('#busqueda').on('keyup', function() {
    let filtro = $(this).val().toLowerCase();
    $('#contenedor-items .item').each(function() {
      let texto = $(this).find('.nombre-item').text().toLowerCase();
      $(this).toggle(texto.includes(filtro));
    });
  });
</script>
  <?php include 'footer.php'; ?>
</body>
</html>
