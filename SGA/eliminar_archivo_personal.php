<?php
session_start();
if (!isset($_SESSION['usuario'])) header("Location: login.php");
$u=$_SESSION['usuario'];
$r=$_GET['ruta']??'';
$n=$_GET['nombre']??'';
$base="almacen_personal/$u";
$dir="$base/$r";
$dir=realpath($dir)?:$dir;
if(strpos($dir, realpath($base))!==0) die('Ruta inválida');
$path="$dir/$n";
$path=realpath($path)?:$path;
if(strpos($path, realpath($base))!==0) die('Acceso no autorizado');
if(is_dir($path)) {
  $it=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST);
  foreach($it as $f) $f->isDir()? rmdir($f->getRealPath()): unlink($f->getRealPath());
  rmdir($path);
} else if(is_file($path)) unlink($path);
header("Location: almacen_personal.php?ruta=".urlencode($r));
exit;
