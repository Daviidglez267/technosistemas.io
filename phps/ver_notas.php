<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: ../phps/login.php"); exit; }
require __DIR__ . '/db.php';

$usuario = $_SESSION['usuario'];
$rol = $_SESSION['rol'] ?? 'student';

// Inicializar siempre para evitar warning
$rows = [];

if ($rol === 'student') {
  $stmt = $pdo->prepare('SELECT * FROM archivos WHERE usuario = ? ORDER BY fecha_subida DESC');
  $stmt->execute([$usuario]);
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
  // Profesor: permitir filtrado por estudiante
  $filter = trim($_GET['student'] ?? '');
  if ($filter !== '') {
    $stmt = $pdo->prepare('SELECT * FROM archivos WHERE usuario LIKE ? ORDER BY fecha_subida DESC');
    $stmt->execute(['%'.$filter.'%']);
  } else {
    $stmt = $pdo->query('SELECT * FROM archivos ORDER BY fecha_subida DESC');
  }
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Ver notas</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg">
  <header class="topbar">
    <div>Notas — <?= htmlspecialchars($usuario) ?></div>
    <nav><a class="btn ghost" href="portal.php">Volver</a></nav>
  </header>

  <main class="container">
    <?php if ($rol === 'teacher'): ?>
      <form class="card grid" method="get">
        <label>Filtrar por estudiante
          <input type="text" name="student" value="<?= htmlspecialchars($_GET['student'] ?? '') ?>" placeholder="Nombre">
        </label>
        <button class="btn primary" type="submit">Filtrar</button>
      </form>
    <?php endif; ?>

    <section class="card">
      <div class="table">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Estudiante</th>
              <th>Materia</th>
              <th>Grupo</th>
              <th>Archivo</th>
              <th>Subido</th>
              <th>Nota</th>
              <th>Comentario</th>
            </tr>
          </thead>
          <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="8">Sin registros.</td></tr>
          <?php else: foreach ($rows as $r): ?>
            <tr>
              <td><?= (int)$r['id'] ?></td>
              <td><?= htmlspecialchars($r['usuario']) ?></td>
              <td><?= htmlspecialchars($r['materia']) ?></td>
              <td><?= htmlspecialchars($r['grupo']) ?></td>
              <td><a href="<?= htmlspecialchars($r['ruta']) ?>" target="_blank"><?= htmlspecialchars($r['nombre']) ?></a></td>
              <td><?= date("d-m-Y h:i A", strtotime($r['fecha_subida'])) ?></td>
              <td><?= $r['nota'] !== null ? htmlspecialchars($r['nota']) : '—' ?></td>
              <td><?= $r['feedback'] !== null ? htmlspecialchars($r['feedback']) : '—' ?></td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>
