<?php
session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $contraseña = $_POST['contraseña'] ?? '';

    // consulta para obtener el hash de la contraseña
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $fila = $resultado->fetch_assoc();

        // verif la contraseña usando password_verify
        if (password_verify($contraseña, $fila['contraseña'])) {
            $_SESSION['usuario'] = $usuario;
            $_SESSION['nombre'] = $fila['nombre'];
            $_SESSION['tipo_usuario'] = trim(strtolower($fila['tipo_usuario'])); // ← Normalizado
            $_SESSION['area'] = $fila['area'];

            // verif si la contraseña es igual al nombre de usuario
            if ($usuario === $contraseña) {
                header("Location: cambiar_contraseña_obligatoria.php");
                exit();
            }

            // redirigir según tipo de usuario
            if ($_SESSION['tipo_usuario'] === 'super') {
                header("Location: super_dashboard.php");
            } elseif ($_SESSION['tipo_usuario'] === 'privilegiado') {
                header("Location: dashboard.php");
            } else {
                header("Location: dashboard_simple.php");
            }
            exit;
        }
    }

    // error si no se encuentra el usuario o la contraseña es incorrecta
    $_SESSION['error'] = "Usuario o contraseña incorrectos.";
    header("Location: index.php");
    exit;
} else {
    header("Location: index.php");
    exit;
}
?>
