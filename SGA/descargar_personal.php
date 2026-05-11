<?php
session_start();
if (!isset($_SESSION['usuario'])) exit;
$u=$_SESSION['usuario'];
$r=$_GET['ruta']??'';
$f=$_GET['archivo']??'';
$base="almacen_personal/$u";
$dir="$base/$r";
$fp="$dir/$f";
if(!file_exists($fp) || strpos(realpath($fp), realpath($base))!==0) exit('No autorizado');
header('Content-Disposition: attachment; filename="'.basename($fp).'"');
header('Content-Type: application/octet-stream');
readfile($fp);
exit;
