<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: index.php'); exit; }
if (($_SESSION['rol'] ?? '') !== 'student') { header('Location: portal.php'); exit; }

require __DIR__ . '/materias_data.php';

// 📂 Carpeta de subidas
$UPLOAD_DIR = __DIR__ . '/uploads';

// 🚀 Nuevo límite: 50 GB
$MAX_MB = 51200;

// (⚠️ Recuerda: el límite real está en php.ini y Apache)
ini_set('max_execution_time', '0');  
ini_set('max_input_time', '0');
ini_set('memory_limit', '-1');

// ✅ Ahora permitimos cualquier tipo de archivo
$ALLOWED = []; // vacío = todos permitidos

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $usuario = $_SESSION['usuario'];
  $group   = trim($_POST['grupo'] ?? '');
  $subject = trim($_POST['materia'] ?? '');

  if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
    $msg = 'Debes seleccionar un archivo válido.';
  } else {
    if (!is_dir($UPLOAD_DIR)) @mkdir($UPLOAD_DIR, 0775, true);
    $original = $_FILES['archivo']['name'];
    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    $unique   = uniqid('sub_', true) . '_' . preg_replace('/[^A-Za-z0-9_.-]/','_', $original);
    $dest     = $UPLOAD_DIR . '/' . $unique;
    $size     = (int)$_FILES['archivo']['size'];

    if ($size <= 0 || $size > $MAX_MB*1024*1024) {
      $msg = 'Archivo demasiado grande (máx. ' . $MAX_MB . ' MB).';
    } elseif (!move_uploaded_file($_FILES['archivo']['tmp_name'], $dest)) {
      $msg = 'No se pudo guardar el archivo.';
    } else {
      $conexion = new mysqli("localhost", "root", "", "portal");
      if ($conexion->connect_error) {
        die("Error en la conexión: " . $conexion->connect_error);
      }

      $sql = "INSERT INTO archivos (nombre, ruta, usuario, materia, grupo) VALUES (?, ?, ?, ?, ?)";
      $stmt = $conexion->prepare($sql);
      $ruta = 'uploads/' . $unique;
      $stmt->bind_param("sssss", $original, $ruta, $usuario, $subject, $group);
      $stmt->execute();

      $msg = '✅ Archivo subido con éxito.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Subir archivo</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: url("../img/fondo_3.jpg") no-repeat center center fixed;
      background-size: cover;
      color: #f9f9f9;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 25px;
      background: rgba(0,0,0,0.55);
      backdrop-filter: blur(6px);
    }
    header div { font-size: 18px; font-weight: bold; }
    header a {
      background: #facc15;
      color: #111;
      padding: 8px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: transform 0.2s ease;
    }
    header a:hover { transform: scale(1.05); }

    main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
    }

    form {
      background: rgba(255, 255, 255, 0.95);
      color: #111;
      padding: 30px;
      border-radius: 18px;
      width: 450px;
      display: flex;
      flex-direction: column;
      gap: 20px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.4);
      animation: zoomIn 0.7s ease;
    }

    form h2 {
      text-align: center;
      margin: 0;
      color: #1e3c72;
    }

    label { font-weight: bold; font-size: 14px; }

    input, select {
      margin-top: 6px;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 14px;
    }

    button {
      background: linear-gradient(90deg, #2563eb, #3b82f6);
      color: white;
      font-size: 16px;
      padding: 12px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: transform 0.2s, box-shadow 0.3s;
    }
    button:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.3);
    }

    .alert {
      margin-bottom: 15px;
      padding: 12px;
      border-radius: 8px;
      text-align: center;
      font-weight: bold;
      animation: fadeIn 0.8s ease;
      transition: opacity 1s ease;
    }
    .ok { background: #22c55e; color: white; }
    .error { background: #ef4444; color: white; }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes zoomIn {
      from { opacity: 0; transform: scale(0.8); }
      to { opacity: 1; transform: scale(1); }
    }
  </style>
</head>
<body>
  <header>
    <div>📚 Subir archivo — <?= htmlspecialchars($_SESSION['usuario']) ?></div>
    <a href="portal.php">Volver</a>
  </header>

  <main>
    <div>
      <?php if ($msg): ?>
        <div class="alert <?= strpos($msg,'éxito')!==false ? 'ok' : 'error' ?>" id="alert-box">
          <?= htmlspecialchars($msg) ?>
        </div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <h2>📤 Subida de Archivos</h2>

        <label>Materia
          <select name="materia" required>
            <option value="">Selecciona…</option>
            <?php foreach ($MATERIAS as $m): ?>
              <option value="<?= htmlspecialchars($m) ?>"><?= htmlspecialchars($m) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label>Grupo / Curso (opcional)
          <input type="text" name="grupo" placeholder="Ej: 3T">
        </label>

        <label>Archivo (máx. 50 GB)
          <input type="file" name="archivo" required>
        </label>

        <button type="submit">🚀 Subir Archivo</button>
      </form>
    </div>
  </main>

  <script>
    // ⏳ Ocultar el mensaje después de 5 segundos
    setTimeout(() => {
      const alertBox = document.getElementById('alert-box');
      if (alertBox) {
        alertBox.style.opacity = '0';
        setTimeout(() => alertBox.remove(), 1000); // elimina tras desvanecer
      }
    }, 5000);
  </script>
</body>
</html>
