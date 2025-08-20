<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Clase Virtual</title>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: url("/portal_educativo/img/fondo_2.jpg") no-repeat center center/cover;
      position: relative;
      overflow: hidden;
    }

    /* Overlay con degradado para mejorar la legibilidad */
    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
      backdrop-filter: blur(2px);
      z-index: 1;
    }

    /* Tarjeta principal */
    .card {
      background: #fff;
      border-radius: 20px;
      padding: 50px 70px;
      text-align: center;
      box-shadow: 0 10px 30px rgba(0,0,0,0.25);
      position: relative;
      z-index: 2;
      animation: fadeIn 1.2s ease, floatCard 5s ease-in-out infinite;
    }

    /* Animación de entrada */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Animación flotante */
    @keyframes floatCard {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    h1 {
      font-size: 2.2em;
      color: #2c3e50;
      margin-bottom: 25px;
    }

    .btn {
      display: block;
      padding: 16px 22px;
      margin: 15px 0;
      border-radius: 12px;
      font-weight: bold;
      border: none;
      color: #fff;
      background: #3498db;
      text-decoration: none;
      transition: all 0.3s ease;
      font-size: 1.1em;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .btn:hover {
      transform: scale(1.08);
      box-shadow: 0 8px 20px rgba(0,0,0,0.25);
    }

    .btn.alt {
      background: #2ecc71;
    }
  </style>
  <!-- Fuente moderna y legible -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
  <!-- Contenido -->
  <div class="card">
    <h1>📚 Clase Virtual</h1>
    <a href="https://meet.jit.si/ClaseVirtualDemo123" target="_blank" class="btn">🚀 Unirse a la Clase</a>
    <a href="portal.php" class="btn alt">⬅ Volver al Portal</a>
  </div>
</body>
</html>
