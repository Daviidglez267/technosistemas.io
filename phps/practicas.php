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
  <title>Prácticas Empresariales</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
      margin: 0;
      padding: 0;
      color: #fff;
    }
    header {
      background: rgba(0,0,0,0.8);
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
      font-size: 32px;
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
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      padding: 12px;
      text-align: left;
    }
    th {
      background: rgba(56,189,248,0.2);
      color: #38bdf8;
    }
    tr:nth-child(even) {
      background: rgba(255,255,255,0.05);
    }
    tr:hover {
      background: rgba(255,255,255,0.1);
    }
  </style>
</head>
<body>
  <header>
    <div>Bienvenido, <b><?= htmlspecialchars($usuario) ?></b> 👋</div>
    <a href="portal.php" class="volver">⬅ Volver al Portal</a>
  </header>

  <div class="container">
    <h2>🚀 Prácticas Empresariales - SENA</h2>

    <!-- Introducción -->
    <div class="card">
      <h3>📌 ¿Qué son las prácticas empresariales?</h3>
      <p>
        Las <b>prácticas empresariales</b> son un espacio donde los estudiantes
        aplican sus conocimientos en empresas reales, fortaleciendo competencias 
        laborales y desarrollando su perfil profesional.
      </p>
    </div>

    <!-- Objetivos -->
    <div class="card">
      <h3>🎯 Objetivos</h3>
      <ul>
        <li>Aplicar los conocimientos adquiridos en un entorno laboral real.</li>
        <li>Desarrollar habilidades blandas: liderazgo, comunicación, trabajo en equipo, entre otras</li>
        <li>Facilitar la inserción laboral de los estudiantes.</li>
      </ul>
    </div>

    <!-- Requisitos -->
    <div class="card">
      <h3>✅ Requisitos</h3>
      <ul>
        <li>Tener un puntaje del minimo del 90% de asistido en clases.</li>
        <li>Tener un puntaje aprobado minimo del 70% de notas en cada materia vista.</li>
        <li>No tener sanciones académicas o disciplinarias.</li>
        <li>Tener minimo 17 años.</li>
        <li>Tener una excelente presentación personal en la empresa aliada y una correcta disciplina.</li>
      </ul>
    </div>

    <!-- Beneficios -->
    <div class="card">
      <h3>🌟 Beneficios</h3>
      <ul>
        <li>Experiencia laboral certificada.</li>
        <li>Posibilidad de vinculación con la empresa.</li>
        <li>Mejora del perfil profesional.</li>
      </ul>
    </div>

    <!-- Empresas Aliadas -->
    <div class="card">
      <h3>🏢 Empresas Aliadas</h3>
      <table>
        <tr>
          <th>Empresa</th>
          <th>Sector</th>
          <th>Ciudad</th>
        </tr>
        <tr>
          <td>Microsoft</td>
          <td>Tecnología</td>
          <td>Bogotá D.C.</td>
        </tr>
        <tr>
          <td>Mundo Digital</td>
          <td>Servicio Técnico</td>
          <td>Bogotá D.C. y Cali</td>
        </tr>
        <tr>
          <td>Bancolombia</td>
          <td>Financiero</td>
          <td>Bogotá</td>
        </tr>
      </table>
    </div>

  </div>
</body>
</html>
