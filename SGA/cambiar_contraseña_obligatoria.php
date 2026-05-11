<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nueva_contraseña = $_POST['nueva_contraseña'];
    $confirmar_contraseña = $_POST['confirmar_contraseña'];

    if ($nueva_contraseña !== $confirmar_contraseña) {
        $error = "Las contraseñas no coinciden.";
    } elseif (strlen($nueva_contraseña) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres.";
    } else {
        $hash = password_hash($nueva_contraseña, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE usuarios SET contraseña = ? WHERE usuario = ?");
        $stmt->bind_param("ss", $hash, $_SESSION['usuario']);
        $stmt->execute();
        session_destroy();
        header("Location: index.php?mensaje=contraseña_actualizada");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cambiar Contraseña</title>
    <style>
        body { font-family: Arial; background: #f3f3f3; padding: 20px; }
        form { max-width: 400px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px #ccc; }
        input[type="password"], input[type="submit"] {
            width: 100%; padding: 10px; margin-top: 10px; border-radius: 5px;
        }
        .error { color: red; }
    </style>
</head>
<body>
    <form method="POST">
        <h2>Actualizar Contraseña</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <label>Nueva contraseña:</label>
        <input type="password" name="nueva_contraseña" required>
        <label>Confirmar contraseña:</label>
        <input type="password" name="confirmar_contraseña" required>
        <input type="submit" value="Actualizar">
    </form>
</body>
</html>
