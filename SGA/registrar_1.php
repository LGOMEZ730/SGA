<?php
require_once 'conexion.php';

// datos del primer usuario 
$usuario = 'ADMIN.ESPE';
$nombre = 'Administrador General';
$tipo_usuario = 'super';
$area = 'COMUNICACIONES';
$contraseña = 'admin';  // contraseña original

// verificar si ya existe
$stmt_check = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
$stmt_check->bind_param("s", $usuario);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows > 0) {
    echo "❌ El usuario '$usuario' ya existe en la base de datos.";
    exit;
}
$stmt_check->close();

// encriptar la contraseñaa
$hash = password_hash($contraseña, PASSWORD_DEFAULT);

// insertar usuario
$stmt = $conn->prepare("INSERT INTO usuarios (usuario, nombre, tipo_usuario, area, contraseña) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $usuario, $nombre, $tipo_usuario, $area, $hash);

if ($stmt->execute()) {
    echo "✅ Usuario '$usuario' creado correctamente. Ahora podés iniciar sesión.";
} else {
    echo "❌ Error al crear el usuario: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>