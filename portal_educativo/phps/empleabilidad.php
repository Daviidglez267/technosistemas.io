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
  <meta charset="UTF-8">
  <title>Ruta de Empleabilidad - CAFAM</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      margin: 0;
      padding: 0;
      color: #fff;
    }
    header {
      background: rgba(0,0,0,0.7);
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 18px;
    }
    header b { color: #38bdf8; }
    a.volver {
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      padding: 6px 12px;
      border-radius: 8px;
      background: linear-gradient(90deg, #9333ea, #2563eb);
    }
    .container {
      margin: 30px auto;
      max-width: 1100px;
      padding: 20px;
    }
    h2 {
      text-align: center;
      font-size: 34px;
      text-shadow: 0 0 15px #38bdf8;
      margin-bottom: 40px;
    }
    .card {
      background: rgba(255,255,255,0.05);
      border-radius: 20px;
      padding: 25px;
      margin-bottom: 30px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.6);
      transition: transform 0.3s ease;
    }
    .card:hover {
      transform: scale(1.03);
    }
    h3 {
      color: #38bdf8;
      margin-bottom: 10px;
    }
    ul {
      margin: 10px 0 20px 20px;
      line-height: 1.6;
    }
    .btn {
      display: inline-block;
      padding: 12px 24px;
      background: linear-gradient(90deg, #2563eb, #38bdf8, #9333ea);
      border-radius: 30px;
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
      margin: 5px;
    }
    .btn:hover {
      box-shadow: 0 0 15px #38bdf8;
    }
    /* Línea de tiempo */
    .timeline {
      position: relative;
      margin: 30px 0;
      padding-left: 40px;
    }
    .timeline::before {
      content: "";
      position: absolute;
      left: 20px;
      top: 0;
      bottom: 0;
      width: 4px;
      background: #38bdf8;
      border-radius: 2px;
    }
    .step {
      margin-bottom: 25px;
      position: relative;
    }
    .step::before {
      content: "✔";
      position: absolute;
      left: -5px;
      top: 0;
      background: #38bdf8;
      color: #fff;
      border-radius: 50%;
      width: 28px;
      height: 28px;
      text-align: center;
      line-height: 28px;
      font-weight: bold;
      box-shadow: 0 0 8px #38bdf8;
    }
    .step h4 {
      margin: 0 0 5px 40px;
      color: #93c5fd;
    }
    .step p {
      margin: 0 0 0 40px;
    }
  </style>
</head>
<body>
  <header>
    <div>Bienvenido, <b><?= htmlspecialchars($usuario) ?></b> 👋</div>
    <a href="portal.php" class="volver">⬅ Volver al Portal</a>
  </header>

  <div class="container">
    <h2>🌟 Ruta de Empleabilidad con CAFAM</h2>

    <!-- Introducción -->
    <div class="card">
      <h3>📌 ¿Qué es la Ruta de Empleabilidad?</h3>
      <p>
        La <b>Ruta de Empleabilidad con CAFAM</b> es un programa diseñado para apoyar a los estudiantes 
        y egresados en la búsqueda de empleo, conectándolos con oportunidades reales en empresas 
        de diferentes sectores productivos.
      </p>
    </div>

    <!-- Etapas -->
    <div class="card">
      <h3>🛤 Etapas de la Ruta</h3>
      <div class="timeline">
        <div class="step">
          <h4>1. Registro</h4>
          <p>Inscripción del estudiante en la plataforma de empleabilidad de CAFAM.</p>
        </div>
        <div class="step">
          <h4>2. Orientación</h4>
          <p>Sesiones de preparación: hoja de vida, entrevistas y competencias laborales.</p>
        </div>
        <div class="step">
          <h4>3. Búsqueda</h4>
          <p>Acceso a la bolsa de empleo con vacantes actualizadas.</p>
        </div>
        <div class="step">
          <h4>4. Postulación</h4>
          <p>Aplicación directa a vacantes de empresas aliadas a CAFAM.</p>
        </div>
        <div class="step">
          <h4>5. Vinculación</h4>
          <p>Proceso de selección y posible vinculación laboral.</p>
        </div>
      </div>
    </div>

    <!-- Beneficios -->
    <div class="card">
      <h3>🌟 Beneficios</h3>
      <ul>
        <li>Acceso a ofertas laborales exclusivas de CAFAM y sus aliados.</li>
        <li>Acompañamiento en todo el proceso de empleabilidad.</li>
        <li>Capacitaciones en competencias blandas y técnicas.</li>
      </ul>
    </div>

    <!-- Documentos -->
    <div class="card" style="text-align:center;">
      <h3>📂 Recursos y Guías</h3>
      <a href="documentos/guia_empleabilidad.pdf" class="btn">📘 Guía de Empleabilidad</a>
      <a href="https://www.cafam.com.co/empleo" target="_blank" class="btn">🌐 Vacantes CAFAM</a>
    </div>
  </div>
</body>
</html>
