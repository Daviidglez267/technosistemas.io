<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$directorio = __DIR__ . "/uploads/certificados/";

if (!isset($_GET['archivo'])) {
    die("Archivo no especificado.");
}

$archivo = basename($_GET['archivo']);
$ruta = $directorio . $archivo;

if (!file_exists($ruta)) {
    die("El archivo no existe.");
}

// 🔹 Forzar descarga
header("Content-Description: File Transfer");
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"" . $archivo . "\"");
header("Content-Length: " . filesize($ruta));
flush();
readfile($ruta);
exit;
