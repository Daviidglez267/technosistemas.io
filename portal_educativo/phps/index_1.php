<?php
session_start();
require __DIR__ . '/usuarios.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $usuario  = trim($_POST['usuario'] ?? '');
  $password = trim($_POST['password'] ?? '');

  if ($usuario !== '' && isset($usuarios[$usuario]) && $usuarios[$usuario] === $password) {
    $_SESSION['usuario'] = $usuario;
    $_SESSION['rol'] = ($usuario === 'Profesor') ? 'teacher' : 'student';
    header('Location: portal.php');
    exit;
  } else {
    $error = 'Usuario o contraseña incorrectos.';
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Portal Educativo — Iniciar sesión</title>
  <link rel="stylesheet" href="/portal_educativo/phps/style.css">
  <style>
    .btn-volver {
      display: inline-block;
      padding: 12px 40px;
      background: linear-gradient(to bottom, #00c6ff, #0072ff); /* Azul degradado */
      color: #000;
      text-decoration: none;
      font-weight: bold;
      font-size: 14px;
      border-radius: 12px;
      text-align: center;
      transition: all 0.3s ease;
    }
</style>
</head>
<body class="bg">
  <div class="card login">
    <h2>Portal Educativo</h2>
    <p class="muted">Ingresa con tu <b>nombre</b> y tu <b>cédula</b>.</p>
    <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post" class="grid">
      <label>Usuario (Nombre completo)
        <input type="text" name="usuario" required placeholder="Ej: Juan Perez">
      </label>
      <label>Contraseña (Cédula)
        <input type="password" name="password" required placeholder="Ej: 123456789">
      </label>
      <button class="btn primary" type="submit">Ingresar</button>
      <a href="/portal_educativo/templatemo_429_pro_audio/Principal.html" class="btn-volver">Volver a la Página Empresarial</a>
    </form>
  </div>
</body>
</html>
