<?php
session_start();

// destruir todas las variables de sesión
$_SESSION = [];

// destruir la sesión
session_destroy();

// Redirigir al login
header("Location: login.php");
exit;
?>
