<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) { 
    header('Location: index.php'); 
    exit; 
}
$usuario = $_SESSION['usuario'];

// Lista de materias
$materias = [
  "Programación web (HTML y CSS)",
  "Diseño de algoritmia (PSEINT)",
  "Estructura de datos",
  "Programación Orientada a Objetos (POO)",
  "Programacion I",
  "Matematica basica",
  "Bases de datos 1",
  "Seguridad Informatica",
  "Cyberseguridad",
  "Ofimatica (Office)",
  "Técnico Mantenimiento de computo",
  "Manejo de computo",
  "Ingenieria de automatización",
  "Diseño gráfico",
  "Manejo de servicio técnico (CELULARES)",
  "Curso de operador CCTV (Circuito Cerrado de Televisión)",
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Materias</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <style>
    /* Reset útil y prevención de scroll lateral */
    * { box-sizing: border-box; }
    html, body { width: 100%; }
    body {
      margin: 0;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", "Liberation Sans", sans-serif;
      color: #f8fafc;
      background:
        radial-gradient(1200px 600px at 10% -20%, #1e293b 0%, transparent 60%) no-repeat,
        radial-gradient(1000px 600px at 110% 10%, #0f172a 0%, transparent 55%) no-repeat,
        linear-gradient(180deg, #0b1220 0%, #0b1220 100%);
      min-height: 100vh;
      overflow-x: hidden; /* ✅ sin scroll horizontal */
    }

    /* Encabezado */
    header {
      position: sticky; top: 0; z-index: 10;
      display: flex; align-items: center; justify-content: space-between;
      padding: 16px 24px;
      background: rgba(15, 23, 42, 0.7);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid rgba(148,163,184,.15);
    }
    .title {
      display: flex; align-items: center; gap: 10px;
      font-weight: 700; letter-spacing: .2px;
    }
    .title .dot { width: 10px; height: 10px; border-radius: 50%; background: #38bdf8; box-shadow: 0 0 12px #38bdf8; }
    .back-btn {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 10px 18px; border-radius: 9999px; text-decoration: none; font-weight: 700;
      background: linear-gradient(90deg, #2563eb, #38bdf8);
      background-size: 200% 100%;
      color: #fff; transition: transform .25s ease, box-shadow .25s ease, background-position .5s ease;
      box-shadow: 0 6px 18px rgba(37,99,235,.25);
    }
    .back-btn:hover { transform: translateY(-1px); background-position: 100% 0; box-shadow: 0 8px 26px rgba(56,189,248,.35); }

    /* Contenedor central (usa todo el ancho disponible sin desbordar) */
    .wrap {
      width: min(1200px, 100% - 32px); /* ✅ ocupa 100% con respiración lateral */
      margin: 28px auto 48px;
    }

    /* Barra superior con saludo + buscador */
    .topbar {
      display: grid; grid-template-columns: 1fr 320px; gap: 16px; align-items: center;
      margin-bottom: 18px;
    }
    @media (max-width: 800px) {
      .topbar { grid-template-columns: 1fr; }
    }
    .hello { font-size: clamp(18px, 2.4vw, 22px); font-weight: 700; color: #e2e8f0; }
    .hello b { color: #38bdf8; text-shadow: 0 0 10px rgba(56,189,248,.6); }

    .search {
      display: flex; align-items: center; gap: 10px;
      padding: 12px 14px; border-radius: 12px;
      background: rgba(2,6,23,.6);
      border: 1px solid rgba(148,163,184,.18);
      box-shadow: inset 0 0 0 1px rgba(56,189,248,.05);
    }
    .search input {
      width: 100%; border: 0; outline: 0; background: transparent; color: #e5e7eb;
      font-size: 15px;
    }

    /* Lista de cartas horizontales */
    .list { display: grid; gap: 14px; }

    .card {
      display: grid;
      grid-template-columns: 64px 1fr auto;
      align-items: center;
      width: 100%;
      padding: 16px;
      border-radius: 16px;
      background: linear-gradient(180deg, rgba(2,6,23,.75), rgba(2,6,23,.6));
      border: 1px solid rgba(148,163,184,.18);
      box-shadow: 0 10px 24px rgba(2,6,23,.45), inset 0 0 0 1px rgba(56,189,248,.04);
      transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }
    .card:hover { transform: translateY(-2px); border-color: rgba(56,189,248,.35); box-shadow: 0 16px 38px rgba(56,189,248,.12); }

    .icon {
      display: grid; place-items: center;
      width: 48px; height: 48px; border-radius: 12px;
      background: radial-gradient(120% 120% at 20% 20%, rgba(56,189,248,.35), rgba(99,102,241,.25));
      border: 1px solid rgba(148,163,184,.18);
      color: #e2e8f0; font-size: 22px;
    }

    .meta { display: grid; gap: 4px; }
    .name { font-weight: 700; line-height: 1.2; color: #f1f5f9; }
    .badges { display: flex; flex-wrap: wrap; gap: 8px; }
    .badge {
      font-size: 12px; padding: 6px 10px; border-radius: 999px;
      background: rgba(30,41,59,.7); color: #cbd5e1; border: 1px solid rgba(148,163,184,.18);
    }

    .cta {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 10px 14px; border-radius: 10px; text-decoration: none; white-space: nowrap;
      font-weight: 700; color: #0b1220; background: linear-gradient(90deg, #22d3ee, #60a5fa);
      background-size: 200% 100%;
      transition: background-position .35s ease, transform .18s ease, box-shadow .18s ease;
      box-shadow: 0 8px 18px rgba(96,165,250,.25);
    }
    .cta:hover { background-position: 100% 0; transform: translateY(-1px); box-shadow: 0 10px 24px rgba(96,165,250,.35); }

    /* Estados vacíos / ayuda */
    .empty {
      display: none; text-align: center; padding: 28px; border-radius: 14px;
      background: rgba(2,6,23,.6); border: 1px dashed rgba(148,163,184,.25); color: #cbd5e1;
    }
  </style>
</head>
<body>
  <header>
    <div class="title"><span class="dot"></span> <span>Materias</span></div>
    <a href="portal.php" class="back-btn" title="Volver al portal">⬅ Volver al Portal</a>
  </header>

  <main class="wrap">
    <div class="topbar">
      <div class="hello">Hola <b><?= htmlspecialchars($usuario) ?></b> 👋 &nbsp;Explora tus materias disponibles:</div>
      <label class="search" aria-label="Buscar materia">
        🔎
        <input id="q" type="search" placeholder="Buscar materia (ej. Programación, Bases de datos…)">
      </label>
    </div>

    <section id="lista" class="list" aria-live="polite">
      <?php
        // Generamos cada carta horizontal
        foreach ($materias as $m):
          // emoji simple según palabra clave
          $emoji = "📘";
          $k = mb_strtolower($m, 'UTF-8');
          if (str_contains($k,'program')) $emoji = '💻';
          elseif (str_contains($k,'datos')) $emoji = '🗄️';
          elseif (str_contains($k,'seguridad') || str_contains($k,'cyber')) $emoji = '🛡️';
          elseif (str_contains($k,'diseño')) $emoji = '🎨';
          elseif (str_contains($k,'automat')) $emoji = '⚙️';
          elseif (str_contains($k,'cctv')) $emoji = '📹';
          elseif (str_contains($k,'mantenimiento') || str_contains($k,'servicio')) $emoji = '🛠️';
          elseif (str_contains($k,'matemat')) $emoji = '📐';
          elseif (str_contains($k,'office') || str_contains($k,'ofim')) $emoji = '📝';
          elseif (str_contains($k,'estructura')) $emoji = '🧱';

          // badge sugerido
          $badge = 'Curso';
          if (str_contains($k,'poo')) $badge = 'POO';
          elseif (str_contains($k,'pseint')) $badge = 'PSeInt';
          elseif (str_contains($k,'html') || str_contains($k,'css')) $badge = 'Front-End';
          elseif (str_contains($k,'automat')) $badge = 'Industrial';
          elseif (str_contains($k,'cctv')) $badge = 'Seguridad Física';
          elseif (str_contains($k,'datos')) $badge = 'Data';
      ?>
      <article class="card" data-name="<?= htmlspecialchars($m) ?>">
        <div class="icon"><?= $emoji ?></div>
        <div class="meta">
          <div class="name"><?= htmlspecialchars($m) ?></div>
          <div class="badges">
            <span class="badge"><?= $badge ?></span>
            <span class="badge">Modalidad: Virtual</span>
            <span class="badge">Nivel: Inicial</span>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </section>

    <div id="empty" class="empty">No encontramos materias con ese término. Prueba con otra palabra 😊</div>
  </main>

  <script>
    // Filtro rápido por texto
    const input = document.getElementById('q');
    const lista = document.getElementById('lista');
    const vacio = document.getElementById('empty');

    input.addEventListener('input', () => {
      const q = input.value.trim().toLowerCase();
      let visibles = 0;
      for (const card of lista.querySelectorAll('.card')) {
        const name = card.dataset.name.toLowerCase();
        const show = !q || name.includes(q);
        card.style.display = show ? 'grid' : 'none';
        if (show) visibles++;
      }
      vacio.style.display = visibles ? 'none' : 'block';
    });
  </script>
</body>
</html>
