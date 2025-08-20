<?php
session_start();
include __DIR__ . "/../db.php";

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'profesor') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_estudiante = $_POST['id_estudiante'] ?? null;
    $notas = $_POST['notas'] ?? [];

    if (!$id_estudiante || !is_array($notas)) die("Datos inválidos");

    $stmt = $pdo->prepare("INSERT INTO notas (id_estudiante, materia, nota) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE nota=?");

    foreach ($notas as $materia => $nota) {
        if ($nota !== "") $stmt->execute([$id_estudiante, $materia, $nota, $nota]);
    }

    echo "✅ Notas guardadas correctamente<br><a href='profesor.php'>Volver</a>";
}
