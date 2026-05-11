<?php
session_start();
if (!isset($_SESSION['usuario']) || !isset($_SESSION['area'])) {
    header("Location: index.php");
    exit();
}

include 'conexion.php';

$area_actual = $_SESSION['area'];

// Marcar como leídos los archivos nuevos
$marcar_leidos = $conn->prepare("UPDATE envios SET leido = 1 WHERE para_area = ? AND leido = 0");
$marcar_leidos->bind_param("s", $area_actual);
$marcar_leidos->execute();

// Obtener los archivos recibidos
$sql = "SELECT * FROM envios WHERE para_area = ? ORDER BY fecha_envio DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $area_actual);
$stmt->execute();
$resultado = $stmt->get_result();

// Determinar destino del botón volver
$dashboard_destino = ($_SESSION['tipo_usuario'] === 'privilegiado') ? 'privilegio_dashboard.php' : 'dashboard.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buzón de Entrada</title>
      <link rel="icon" href="images/SGA.ICO" type="images/SGA.ICO">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background-color: #f0f4f8;
            padding-bottom: 70px; /* espacio para el footer */
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }
        .btn-volver {
            background-color: #1a73e8;
            color: white;
            font-weight: bold;
        }
        .btn-volver:hover {
            background-color: #155ab6;
        }
        .table thead {
            background-color: #1a73e8;
            color: white;
        }
        .mensaje {
            font-weight: 500;
            color: #37474f;
        }
        .archivo-nombre {
            font-size: 0.85rem;
            color: #555;
        }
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
    </style>
</head>
<body>
<div class="container py-4">
    <div class="card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-1"><i class="fas fa-inbox"></i> Buzón de Entrada</h3>
                <p class="text-muted mb-0">Área actual: <strong><?php echo htmlspecialchars($area_actual); ?></strong></p>
            </div>
            <a href="<?php echo $dashboard_destino; ?>" class="btn btn-volver"><i class="fas fa-arrow-left"></i> Volver al Dashboard</a>
        </div>
    </div>

    <div class="card p-4">
        <div class="table-responsive">
            <table id="tablaBuzon" class="table table-striped table-hover align-middle">
                <thead class="text-center">
                    <tr>
                        <th>De</th>
                        <th>Mensaje</th>
                        <th>Archivo</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td class="text-center"><i class="fas fa-user-circle text-primary me-1"></i><?php echo htmlspecialchars($fila['de_area']); ?></td>
                            <td class="mensaje"><?php echo htmlspecialchars($fila['mensaje']); ?></td>
                            <td class="text-center">
                                <?php if (!empty($fila['nombre_servidor']) && file_exists("archivos_enviados/" . $fila['nombre_servidor'])): ?>
                                    <a href="archivos_enviados/<?php echo $fila['nombre_servidor']; ?>" download="<?php echo htmlspecialchars($fila['nombre_original']); ?>" class="btn btn-success btn-sm mb-1">
                                        <i class="fas fa-download"></i> Descargar
                                    </a>
                                    <br><span class="archivo-nombre"><?php echo htmlspecialchars($fila['nombre_original']); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">Sin archivo</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $fila['fecha_envio']; ?></td>
                            <td class="text-center">
                                <form action="eliminar_archivo.php" method="post" onsubmit="return confirm('¿Estás seguro de eliminar este archivo?');">
                                    <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
                                    <input type="hidden" name="archivo" value="<?php echo $fila['nombre_servidor']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash-alt"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
              <body style="display: flex; flex-direction: column; min-height: 100vh;">
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new DataTable('#tablaBuzon', {
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json'
            }
        });
    });
</script>
  <?php include 'footer.php'; ?>
</body>
</html>
