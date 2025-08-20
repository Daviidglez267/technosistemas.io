<?php
session_start();
if (!isset($_SESSION['usuario'])) { 
    header("Location: ../phps/login.php");
    exit; 
}

// Solo profesores pueden acceder
if ($_SESSION['rol'] !== 'teacher') {
    header("Location: portal.php");
    exit;
}

$usuario = $_SESSION['usuario'];
$mensaje = "";

// Carpeta de certificados
$directorio = __DIR__ . "/uploads/certificados/";
if (!is_dir($directorio)) {
    mkdir($directorio, 0777, true);
}

// Subida de archivo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['certificado'])) {
    $archivo = $_FILES['certificado'];
    $nombreArchivo = basename($archivo['name']);
    $rutaDestino = $directorio . $nombreArchivo;

    // Validar extensión
    $extensionesPermitidas = ['pdf', 'jpg', 'jpeg', 'png', 'docx'];
    $extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));

    if (in_array($extension, $extensionesPermitidas)) {
        if (move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
            $mensaje = "✅ Certificado subido correctamente: " . htmlspecialchars($nombreArchivo);
        } else {
            $mensaje = "❌ Error al subir el archivo.";
        }
    } else {
        $mensaje = "⚠ Solo se permiten archivos PDF, JPG, PNG o DOCX.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Subir Certificado</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #000 url('/portal_educativo/img/fondo.jpg') no-repeat center/cover;
      margin: 0;
      padding: 0;
      color: #fff;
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
      margin: 60px auto;
      max-width: 600px;
      background: rgba(255,255,255,0.05);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.7);
      text-align: center;
    }
    h2 {
      margin-bottom: 20px;
      text-shadow: 0 0 10px #38bdf8;
    }
    .mensaje {
      margin: 15px 0;
      font-weight: bold;
      color: #38bdf8;
    }
    form {
      margin-top: 20px;
    }
    input[type="file"] {
      margin: 20px 0;
      padding: 10px;
      border-radius: 8px;
      background: rgba(255,255,255,0.1);
      color: #fff;
    }
    input[type="submit"] {
      padding: 12px 25px;
      background: linear-gradient(90deg, #2563eb, #38bdf8, #9333ea);
      border-radius: 25px;
      border: none;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    input[type="submit"]:hover {
      transform: scale(1.05);
      box-shadow: 0 0 15px #38bdf8;
    }
  </style>
</head>
<body>
  <header>
    <div>Profesor: <b><?= htmlspecialchars($usuario) ?></b> 👨‍🏫</div>
    <a href="portal.php" style="color:white;text-decoration:none;font-weight:bold;">⬅ Volver al Portal</a>
  </header>

  <div class="container">
    <h2>📤 Subir Certificado</h2>

    <?php if ($mensaje): ?>
      <div class="mensaje"><?= $mensaje ?></div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data">
      <label for="certificado">Selecciona un archivo:</label><br>
      <input type="file" name="certificado" id="certificado" required><br>
      <input type="submit" value="Subir Certificado">
    </form>
  </div>
</body>
</html>
