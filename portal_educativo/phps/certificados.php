<?php
date_default_timezone_set("America/Bogota");
session_start();
if (!isset($_SESSION['usuario'])) { 
    header("Location: ../phps/login.php");
    exit; 
}

// Solo estudiantes pueden entrar aquí (opcional, pero recomendado)
if ($_SESSION['rol'] !== 'student') {
    header("Location: portal.php");
    exit;
}

$usuario = $_SESSION['usuario'];

// Carpeta donde el profesor sube certificados
$directorio = __DIR__ . "/uploads/certificados/";

// Si no existe la carpeta, la creamos
if (!is_dir($directorio)) {
    mkdir($directorio, 0777, true);
}

// Escanear archivos
$archivos = array_diff(scandir($directorio), ['.', '..']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Descargar Certificados</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #000 url('/portal_educativo/img/fondo.jpg') no-repeat center/cover;
      margin: 0;
      padding: 0;
      color: #fff;
      text-align: center;
    }
    header {
      background: rgba(0,0,0,0.7);
      padding: 15px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header b { color: #38bdf8; }

    .container {
      margin: 40px auto;
      max-width: 900px;
      background: rgba(255,255,255,0.05);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.7);
    }
    h2 {
      margin-bottom: 20px;
      text-shadow: 0 0 10px #38bdf8;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      color: #fff;
    }
    th, td {
      padding: 12px;
      border-bottom: 1px solid rgba(255,255,255,0.2);
      text-align: left;
    }
    th {
      background: rgba(0,0,0,0.6);
    }
    tr:hover {
      background: rgba(56,189,248,0.2);
    }
    .btn {
      padding: 8px 15px;
      background: linear-gradient(90deg, #2563eb, #38bdf8, #9333ea);
      border-radius: 20px;
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }
    .btn:hover {
      box-shadow: 0 0 15px #38bdf8;
    }
  </style>
</head>
<body>
  <header>
    <div>Bienvenido, <b><?= htmlspecialchars($usuario) ?></b> 👋</div>
    <a href="portal.php" style="color:white;text-decoration:none;font-weight:bold;">⬅ Volver al Portal</a>
  </header>

  <div class="container">
    <h2>📜 Certificados Disponibles</h2>

    <?php if (empty($archivos)): ?>
      <p>No hay certificados disponibles todavía.</p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Nombre del Certificado</th>
            <th>Fecha de Subida</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($archivos as $archivo): 
              $rutaArchivo = $directorio . $archivo;
              $fechaSubida = date("d/m/Y H:i:s", filemtime($rutaArchivo)); // ⏰
          ?>
            <tr>
              <td><?= htmlspecialchars($archivo) ?></td>
              <td><?= $fechaSubida ?></td>
              <td>
                <a class="btn" href="descargar.php?archivo=<?= urlencode($archivo) ?>">Descargar ⬇</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</body>
</html>
