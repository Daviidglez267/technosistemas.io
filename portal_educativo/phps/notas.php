<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: index.php'); exit; }
if (($_SESSION['rol'] ?? '') !== 'teacher') { header("Location: ../phps/login.php"); exit; }

require __DIR__ . '/db.php';

// Guardar/actualizar nota
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['archivo_id'])) {
  $id = (int)$_POST['archivo_id'];
  $grade = trim($_POST['grade'] ?? '');
  $feedback = trim($_POST['feedback'] ?? '');

  if ($id > 0 && $grade !== '') {
    $upd = $pdo->prepare("UPDATE archivos SET nota=?, feedback=? WHERE id=?");
    $upd->execute([$grade, $feedback, $id]);
    $msg = '✅ Nota actualizada y archivo retirado de la lista.';
  } else {
    $msg = '❌ Selecciona un archivo y escribe una nota.';
  }
}

// 🔹 Obtener lista de estudiantes que tienen archivos pendientes de calificación
$estudiantes = $pdo->query("SELECT DISTINCT usuario FROM archivos WHERE nota IS NULL OR nota='' ORDER BY usuario ASC")->fetchAll(PDO::FETCH_COLUMN);

// Estudiante seleccionado
$seleccionado = $_GET['usuario'] ?? '';

$archivos = [];
if ($seleccionado) {
    $stmt = $pdo->prepare("SELECT * FROM archivos WHERE usuario=? AND (nota IS NULL OR nota='') ORDER BY fecha_subida DESC");
    $stmt->execute([$seleccionado]);
    $archivos = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Archivo seleccionado
$archivo_sel = $_GET['archivo'] ?? '';
$archivo_datos = null;
if ($archivo_sel && $seleccionado) {
    foreach ($archivos as $a) {
        if ($a['id'] == $archivo_sel) {
            $archivo_datos = $a;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Gestionar notas</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg">
  <header class="topbar">
    <div>Gestionar notas — Profesor</div>
    <nav><a class="btn ghost" href="portal.php">Volver</a></nav>
  </header>

  <main class="container grid2">
    <?php if ($msg): ?><div class="alert ok"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

    <!-- 🔹 Selección de estudiante -->
    <section class="card">
      <h3>Seleccionar estudiante</h3>
      <form method="get">
        <select name="usuario" onchange="this.form.submit()">
          <option value="">-- Selecciona un estudiante --</option>
          <?php foreach ($estudiantes as $u): ?>
            <option value="<?= htmlspecialchars($u) ?>" <?= $seleccionado === $u ? 'selected' : '' ?>>
              <?= htmlspecialchars($u) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </form>
    </section>

    <!-- 🔹 Archivos pendientes -->
    <?php if ($seleccionado): ?>
    <section class="card">
      <h3>Archivos pendientes de <?= htmlspecialchars($seleccionado) ?></h3>

      <!-- Select de archivos -->
      <form method="get">
        <input type="hidden" name="usuario" value="<?= htmlspecialchars($seleccionado) ?>">
        <label>Seleccionar archivo:
          <select name="archivo" onchange="this.form.submit()">
            <option value="">-- Selecciona un archivo --</option>
            <?php foreach ($archivos as $r): ?>
              <option value="<?= $r['id'] ?>" <?= $archivo_sel == $r['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($r['materia']) ?> - <?= htmlspecialchars($r['nombre']) ?> (<?= date("d-m-Y h:i A", strtotime($r['fecha_subida'])) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </label>
      </form>

      <!-- Tabla -->
      <div class="table">
        <table>
          <thead>
            <tr>
              <th>ID</th><th>Materia</th><th>Grupo</th><th>Archivo</th><th>Subido</th>
            </tr>
          </thead>
          <tbody>
          <?php if (!$archivos): ?>
            <tr><td colspan="5">Este estudiante no tiene archivos pendientes.</td></tr>
          <?php else: foreach ($archivos as $r): ?>
            <tr>
              <td><?= (int)$r['id'] ?></td>
              <td><?= htmlspecialchars($r['materia']) ?></td>
              <td><?= htmlspecialchars($r['grupo']) ?></td>
              <td><a href="<?= htmlspecialchars($r['ruta']) ?>" target="_blank"><?= htmlspecialchars($r['nombre']) ?></a></td>
              <td><?= date("d-m-Y h:i A", strtotime($r['fecha_subida'])) ?></td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </section>
    <?php endif; ?>

    <!-- 🔹 Formulario -->
    <?php if ($archivo_datos): ?>
    <section class="card">
      <h3>Asignar nota para <?= htmlspecialchars($archivo_datos['nombre']) ?></h3>
      <form method="post" class="grid">
        <input type="hidden" name="archivo_id" value="<?= $archivo_datos['id'] ?>">
        <label>Nota
          <input type="text" name="grade" placeholder="Ej: 4.5" required>
        </label>
        <label>Feedback
          <textarea name="feedback" rows="5" placeholder="Comentarios para el estudiante"></textarea>
        </label>
        <button class="btn primary" type="submit">Guardar y retirar de la lista</button>
      </form>
    </section>
    <?php endif; ?>
  </main>
</body>
</html>
