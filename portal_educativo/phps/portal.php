<?php
session_start();
if (!isset($_SESSION['usuario'])) { 
    header("Location: ../phps/login.php");
    exit; 
}
$usuario = $_SESSION['usuario'];
$rol = $_SESSION['rol'] ?? 'student';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Portal Estudiantil</title>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      color: #fff;
      overflow-x: hidden;
      min-height: 100vh;
      background: #000;
    }

    .bg {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: url('/PORTAL_EDUCATIVO/img/fondo.jpg') no-repeat center center/cover;
      z-index: -2;
      animation: zoom 20s ease-in-out infinite alternate;
    }
    @keyframes zoom {
      from { transform: scale(1); }
      to { transform: scale(1.2); }
    }

    .overlay {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.6);
      backdrop-filter: blur(4px);
      z-index: -1;
    }

    header {
      background: rgba(0,0,0,0.6);
      backdrop-filter: blur(10px);
      color: #fff;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.6);
      border-bottom: 1px solid rgba(255,255,255,0.2);
      position: relative;
      z-index: 2;
    }
    header b { color: #38bdf8; }
    header a { cursor: pointer; text-decoration: none; }

    /* ---- Sidebar ---- */
    .sidebar {
      height: 100%;
      width: 0;
      position: fixed;
      top: 0;
      left: 0;
      background-color: rgba(20,20,30,0.95);
      overflow-x: hidden;
      transition: 0.5s;
      padding-top: 60px;
      box-shadow: 4px 0 20px rgba(0,0,0,0.5);
      z-index: 1000;
    }
    .sidebar a {
      padding: 12px 20px;
      text-decoration: none;
      font-size: 18px;
      color: #ddd;
      display: block;
      transition: 0.3s;
    }
    .sidebar a:hover {
      background: linear-gradient(90deg, #2563eb, #9333ea);
      color: white;
      border-radius: 8px;
    }
    .sidebar .closebtn {
      position: absolute;
      top: 15px;
      right: 20px;
      font-size: 30px;
      color: white;
      text-decoration: none;
    }

    .container {
      max-width: 1200px;
      margin: 60px auto;
      padding: 20px;
      background: rgba(255,255,255,0.05);
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.6);
      backdrop-filter: blur(20px);
      display: grid;
      grid-template-columns: 1fr 2fr;
      gap: 30px;
      animation: fadeInUp 1s ease forwards;
      opacity: 0;
      position: relative;
      z-index: 2;
    }
    @keyframes fadeInUp {
      0% { opacity: 0; transform: translateY(30px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .intro h2 {
      font-size: 2.5em;
      margin-bottom: 15px;
      text-shadow: 0 0 15px rgba(56,189,248,0.8);
    }
    .intro p {
      line-height: 1.6;
      color: #e2e8f0;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
    }
    .card {
      background: rgba(255,255,255,0.08);
      border-radius: 18px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform 0.4s ease, box-shadow 0.3s ease;
      position: relative;
    }
    .card:hover {
      transform: translateY(-10px) scale(1.05);
      box-shadow: 0 12px 30px rgba(56,189,248,0.6);
    }
    .card img {
      width: 100%;
      height: 160px;
      object-fit: cover;
    }
    .card-body {
      padding: 18px;
      flex: 1;
    }
    .card-body h4 {
      margin: 0 0 12px;
      color: #fff;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 12px 20px;
      background: linear-gradient(90deg, #2563eb, #38bdf8, #9333ea);
      background-size: 300% auto;
      color: #fff;
      border-radius: 25px;
      text-decoration: none;
      font-size: 0.9em;
      font-weight: 600;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      animation: shine 6s linear infinite;
    }
    @keyframes shine {
      0% { background-position: 0% center; }
      100% { background-position: 200% center; }
    }
    .btn:hover {
      transform: scale(1.1);
      box-shadow: 0 0 25px rgba(56,189,248,0.8);
    }
    @media(max-width: 900px) {
      .container {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="bg"></div>
  <div class="overlay"></div>

  <header>
    <div>Bienvenido, <a onclick="openSidebar()"><b><?= htmlspecialchars($usuario) ?></b> 👋</a></div>
  </header>

  <!-- Sidebar -->
  <div id="sidebar" class="sidebar">
    <a href="javascript:void(0)" class="closebtn" onclick="closeSidebar()">×</a>
    <h2 style="color:white; padding-left:20px;">👤 Perfil</h2>
    <p style="padding-left:20px;"><b>Nombre:</b> <?= htmlspecialchars($usuario) ?></p>
    <p style="padding-left:20px;"><b>Rol:</b> <?= htmlspecialchars($rol) ?></p>
    <a href="perfil.php">🔎 Ver Perfil</a>
    <a href="configuracion.php">⚙️ Configuración</a>
    <a href="salir.php">🚪 Cerrar Sesión</a>
  </div>

<script>
function openSidebar() {
  document.getElementById("sidebar").style.width = "300px";
}
function closeSidebar() {
  document.getElementById("sidebar").style.width = "0";
}
</script>

<div class="container">
  <div class="intro">
    <h2>👋 <?= htmlspecialchars($usuario) ?>, ¿qué deseas hacer?</h2>
    <p>
      Explora tus materias, entra a clases virtuales y gestiona tu aprendizaje con estilo ⚡  
      Este portal está diseñado para motivarte y hacer tu experiencia más dinámica.
    </p>
  </div>

  <div class="cards">
    <!-- Tarjetas comunes para todos -->
    <div class="card">
      <img src="/portal_educativo/img/materias.jpg" alt="materias" />
      <div class="card-body">
        <h4>Materias</h4>
        <a href="materias.php" class="btn">Acceder ↗</a>
      </div>
    </div>
    <div class="card">
      <img src="/portal_educativo/img/clase_virtual.jpeg" alt="Clase Virtual" />
      <div class="card-body">
        <h4>Clase Virtual</h4>
        <a href="virtual.php" class="btn">Acceder ↗</a>
      </div>
    </div>

    <?php if ($rol === 'student'): ?>
      <!-- Solo estudiantes -->
      <div class="card">
        <img src="/portal_educativo/img/subir.png" alt="Subir Archivos" />
        <div class="card-body">
          <h4>Subir archivo</h4>
          <a href="subir.php" class="btn">Acceder ↗</a>
        </div>
      </div>
      <div class="card">
        <img src="/portal_educativo/img/notas.png" alt="Notas" />
        <div class="card-body">
          <h4>Mis Notas</h4>
          <a href="ver_notas.php" class="btn">Acceder ↗</a>
        </div>
      </div>
      <!-- Sección adicional para certificados y prácticas -->
      <div class="card">
        <img src="/portal_educativo/img/certificado.png" alt="Certificado" />
        <div class="card-body">
          <h4>Descargar Certificado</h4>
          <a href="certificados.php" class="btn">Acceder ↗</a>
        </div>
      </div>
      <div class="card">
        <img src="/portal_educativo/img/practicas.jpeg" alt="Prácticas Empresariales" />
        <div class="card-body">
          <h4>Practicas Empresariales</h4>
          <a href="practicas.php" class="btn">Acceder ↗</a>
        </div>
      </div>
      <div class="card">
        <img src="/portal_educativo/img/practicas.jpeg" alt="Ruta de Empleabilidad" />
        <div class="card-body">
          <h4>Ruta de Empleabilidad</h4>
          <a href="empleabilidad.php" class="btn">Acceder ↗</a>
        </div>
      </div>
    <?php else: ?>
      <!-- Solo profesores -->
      <div class="card">
        <img src="/portal_educativo/img/gestionar_notas.jpeg" alt="Gestionar Notas" />
        <div class="card-body">
          <h4>Gestionar Notas</h4>
          <a href="notas.php" class="btn">Acceder ↗</a>
        </div>
      </div>
      <div class="card">
        <img src="/portal_educativo/img/notas.png" alt="Ver Notas" />
        <div class="card-body">
          <h4>Ver Notas</h4>
          <a href="ver_notas.php" class="btn">Acceder ↗</a>
        </div>
      </div>
      <!-- Solo para profesores -->
      <div class="card">
        <img src="/portal_educativo/img/certificado.png" alt="Subir Certificado" />
        <div class="card-body">
          <h4>Subir Certificado</h4>
          <a href="subir_certificado.php" class="btn">Acceder ↗</a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>