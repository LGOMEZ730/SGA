<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario']) || !in_array($_SESSION['tipo_usuario'], ['super', 'privilegiado'])) {
    header("Location: index.php");
    exit;
}

$usuario = $_SESSION['usuario'];
$tipo_usuario = $_SESSION['tipo_usuario'];

$meses = [
    "01" => "ENERO", "02" => "FEBRERO", "03" => "MARZO", "04" => "ABRIL",
    "05" => "MAYO", "06" => "JUNIO", "07" => "JULIO", "08" => "AGOSTO",
    "09" => "SEPTIEMBRE", "10" => "OCTUBRE", "11" => "NOVIEMBRE", "12" => "DICIEMBRE"
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Subir MTO</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f4f4f4; padding: 30px; }
    .card { max-width: 700px; margin: auto; }
    .drop-zone {
        border: 2px dashed #007bff;
        padding: 30px;
        text-align: center;
        cursor: pointer;
        color: #555;
        background-color: #f9f9f9;
    }
    .drop-zone.dragover {
        background-color: #e6f0ff;
    }
    .file-list { margin-top: 20px; }
    .file-icon {
        margin-right: 8px;
    }
  </style>
</head>
<body>
<div class="card shadow p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <a href="<?= $tipo_usuario === 'super' ? 'super_dashboard.php' : 'privilegio_dashboard.php' ?>" class="btn btn-secondary">Volver al Dashboard</a>
    <h4 class="text-primary mb-0">Subir Archivo MTO</h4>
  </div>

  <form id="upload-form" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
      <label class="form-label">Seleccionar Año</label>
      <select name="anio" class="form-select" required>
        <?php
        $actual = date("Y");
        for ($i = $actual; $i <= $actual + 3; $i++) {
            echo "<option value=\"$i\">$i</option>";
        }
        ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Seleccionar Mes</label>
      <select name="mes" class="form-select" required>
        <?php foreach ($meses as $num => $nombre): ?>
          <option value="<?= $num ?>"><?= $nombre ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Tipo de Archivo</label>
      <select name="tipo" class="form-select" required>
        <option value="RX">RX</option>
        <option value="TX">TX</option>
      </select>
    </div>

    <div class="mb-3 drop-zone" id="drop-zone">
      Arrastra y suelta archivos aquí o haz clic para seleccionarlos
      <input type="file" name="archivos[]" id="file-input" class="form-control mt-2" multiple hidden>
    </div>

    <div id="file-list" class="file-list"></div>

    <button type="submit" class="btn btn-primary mt-3">Subir Archivos</button>
    <div id="mensaje" class="mt-3"></div>
  </form>
</div>

<script>
  const dropZone = document.getElementById('drop-zone');
  const fileInput = document.getElementById('file-input');
  const fileList = document.getElementById('file-list');
  const form = document.getElementById('upload-form');
  const mensaje = document.getElementById('mensaje');

  dropZone.addEventListener('click', () => fileInput.click());

  dropZone.addEventListener('dragover', e => {
    e.preventDefault();
    dropZone.classList.add('dragover');
  });

  dropZone.addEventListener('dragleave', () => {
    dropZone.classList.remove('dragover');
  });

  dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.classList.remove('dragover');
    fileInput.files = e.dataTransfer.files;
    showFileList(fileInput.files);
  });

  fileInput.addEventListener('change', () => {
    showFileList(fileInput.files);
  });

  function showFileList(files) {
    fileList.innerHTML = '';
    Array.from(files).forEach(file => {
      const icon = getFileIcon(file.name);
      const item = document.createElement('div');
      item.innerHTML = `<span class="file-icon">${icon}</span> ${file.name}`;
      fileList.appendChild(item);
    });
  }

  function getFileIcon(filename) {
    const ext = filename.split('.').pop().toLowerCase();
    if (['pdf'].includes(ext)) return '📄';
    if (['doc', 'docx'].includes(ext)) return '📝';
    if (['xls', 'xlsx'].includes(ext)) return '📊';
    if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) return '🖼️';
    if (['zip', 'rar'].includes(ext)) return '🗜️';
    return '📁';
  }

  form.addEventListener('submit', e => {
    e.preventDefault();
    const formData = new FormData(form);

    for (let i = 0; i < fileInput.files.length; i++) {
      formData.append("archivos[]", fileInput.files[i]);
    }

    fetch("procesar_subida_mto.php", {
      method: "POST",
      body: formData
    }).then(res => res.text())
      .then(response => {
        mensaje.innerHTML = `<div class="alert alert-success">${response}</div>`;
        fileList.innerHTML = '';
        form.reset();
      }).catch(() => {
        mensaje.innerHTML = `<div class="alert alert-danger">Error al subir archivos</div>`;
      });
  });
</script>
</body>
</html>
