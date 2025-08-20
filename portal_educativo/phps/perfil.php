<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

$usuario = $_SESSION['usuario'];
$rol = $_SESSION['rol'] ?? 'student';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil - Portal Educativo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #0f2027;
            background: linear-gradient(to right, #2c5364, #203a43, #0f2027);
            color: #fff;
        }
        .container {
            max-width: 700px;
            margin: 50px auto;
            background: rgba(0,0,0,0.6);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.5);
        }
        h1 {
            color: #00c6ff;
            text-align: center;
        }
        .info {
            margin-top: 20px;
        }
        .info p {
            font-size: 18px;
            margin: 10px 0;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: #00c6ff;
            color: #000;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Perfil del Estudiante</h1>
        <div class="info">
            <p><strong>👤 Usuario:</strong> <?php echo htmlspecialchars($usuario); ?></p>
            <p><strong>🎓 Rol:</strong> <?php echo htmlspecialchars($rol); ?></p>
            <p><strong>📅 Último acceso:</strong> <?php echo date("d-m-Y H:i:s"); ?></p>
        </div>
        <a href="portal.php">⬅ Volver al Portal</a>
    </div>
</body>
</html>
