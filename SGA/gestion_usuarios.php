<?php
session_start();
require_once 'conexion.php';

// verif de acceso solo para usuario Super o Privilegiado
if (!isset($_SESSION['usuario']) || !in_array(strtolower($_SESSION['tipo_usuario']), ['super', 'privilegiado'])) {
    header("Location: index.php");
    exit();
}

// crear nuevo usuario
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["crear_usuario"])) {
    $usuario = $_POST["usuario"];
    $nombre = $_POST["nombre"];
    $tipo_usuario = $_POST["tipo_usuario"];
    $area = $_POST["area"];
    $contraseña = password_hash($_POST["contraseña"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO usuarios (usuario, nombre, tipo_usuario, area, contraseña) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $usuario, $nombre, $tipo_usuario, $area, $contraseña);
    $stmt->execute();
    $stmt->close();

    header("Location: gestion_usuarios.php");
    exit();
}

// eliminar usuario
if (isset($_GET["eliminar"])) {
    $id = intval($_GET["eliminar"]);
    if ($id !== 1) { // Protege al usuario ADMIN.ESPE con id 1
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: gestion_usuarios.php");
    exit();
}

// Cambiar contraseña
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cambiar_contraseña"])) {
    $id_usuario = intval($_POST["id_usuario"]);
    $nueva_contraseña = password_hash($_POST["nueva_contraseña"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE usuarios SET contraseña = ? WHERE id = ?");
    $stmt->bind_param("si", $nueva_contraseña, $id_usuario);
    $stmt->execute();
    $stmt->close();

    header("Location: gestion_usuarios.php");
    exit();
}

// Obt todos los usuarios
$usuarios = $conn->query("SELECT * FROM usuarios ORDER BY tipo_usuario DESC, area ASC, nombre ASC")->fetch_all(MYSQLI_ASSOC);

// areas disponibles
$areas = ['JEFE', 'SEGUNDO JEFE', 'PERSONAL', 'AYUDANTIA', 'LEGAJOS', 'COMUNICACIONES', 'SAF', 'LOGÍSTICA', 'OPERACIONES', 'NÚCLEO', 'SANIDAD', 'ODONTOLOGÍA', 'PSICOLOGÍA', 'VETERINARIA', 'MOTORIZADA'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
    <script>
        function mostrarFormulario(id) {
            document.querySelectorAll('.formulario-cambio').forEach(f => f.style.display = 'none');
            const formulario = document.getElementById('form-cambio-' + id);
            if (formulario) {
                formulario.style.display = 'block';
            }
        }
    </script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f8;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .contenedor {
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 10px #ccc;
        }

        form {
            margin-bottom: 20px;
        }

        input, select {
            padding: 8px;
            margin: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            padding: 8px 12px;
            border: none;
            background-color: #007BFF;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fafafa;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        .formulario-cambio {
            display: none;
            margin-top: 10px;
            padding: 10px;
            background-color: #f0f0f0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .formulario-cambio input {
            margin-right: 10px;
        }

        .eliminar {
            background-color: #dc3545;
            color: white;
            padding: 6px 10px;
            border-radius: 5px;
            text-decoration: none;
        }

        .eliminar:hover {
            background-color: #b52a37;
        }

    </style>
</head>
<body>
<div class="contenedor">
    <h1>Gestión de Usuarios</h1>

    <form method="POST">
        <input type="text" name="usuario" placeholder="Usuario" required>
        <input type="text" name="nombre" placeholder="Nombre completo" required>
        <select name="tipo_usuario" required>
            <option value="">Tipo de usuario</option>
            <option value="Simple">Simple</option>
            <option value="Privilegiado">Privilegiado</option>
            <?php if (strtolower($_SESSION['tipo_usuario']) === 'super'): ?>
                <option value="Super">Super</option>
            <?php endif; ?>
        </select>
        <select name="area" required>
            <option value="">Área</option>
            <?php foreach ($areas as $area): ?>
                <option value="<?= $area ?>"><?= $area ?></option>
            <?php endforeach; ?>
        </select>
        <input type="password" name="contraseña" placeholder="Contraseña inicial" required>
        <button type="submit" name="crear_usuario">Crear usuario</button>
        
    </form>
    <a class="volver" href="super_dashboard.php">⬅ Volver al Inicio</a>

    <table>
        <thead>
            <tr>
                <th>Usuario</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Área</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?= htmlspecialchars($usuario["usuario"]) ?></td>
                <td><?= htmlspecialchars($usuario["nombre"]) ?></td>
                <td><?= htmlspecialchars($usuario["tipo_usuario"]) ?></td>
                <td><?= htmlspecialchars($usuario["area"]) ?></td>
                <td>
                    <?php if ($usuario["usuario"] !== "ADMIN.ESPE"): ?>
                        <button onclick="mostrarFormulario(<?= $usuario['id'] ?>)">🔒 Cambiar contraseña</button>
                        <a class="eliminar" href="gestion_usuarios.php?eliminar=<?= $usuario["id"] ?>" onclick="return confirm('¿Eliminar este usuario?')">🗑️ Eliminar</a>

                        <form id="form-cambio-<?= $usuario['id'] ?>" class="formulario-cambio" method="POST" action="gestion_usuarios.php">
                            <input type="hidden" name="id_usuario" value="<?= $usuario['id'] ?>">
                            <input type="password" name="nueva_contraseña" placeholder="Nueva contraseña" required>
                            <button type="submit" name="cambiar_contraseña">Guardar</button>
                        </form>
                    <?php else: ?>
                        <span style="color:gray;">Protegido</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
