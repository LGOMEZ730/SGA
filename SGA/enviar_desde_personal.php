<?php
session_start();
if(!isset($_SESSION['usuario'])) exit;
$r=$_GET['ruta']??'';
$f=$_GET['archivo']??'';
$url="formulario_enviar_archivo.php?modo=almacen&ruta=".urlencode($r)."&archivo=".urlencode($f);
header("Location: $url");
exit;
