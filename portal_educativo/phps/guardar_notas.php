<?php
session_start();
include "conexion.php";

if ($_SESSION['rol'] != 'profesor') {
    header("Location: index.php");
    exit();
}

$id_estudiante = $_POST['id_estudiante'];
$notas = $_POST['notas'];

foreach ($notas as $materia => $nota) {
    if ($nota != "") {
        mysqli_query($conexion, "INSERT INTO notas (id_estudiante, materia, nota) 
        VALUES ('$id_estudiante', '$materia', '$nota')
        ON DUPLICATE KEY UPDATE nota='$nota'");
    }
}

echo "✅ Notas guardadas correctamente";
echo "<br><a href='profesor.php'>Volver</a>";
?>
