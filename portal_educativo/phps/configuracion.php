<?php
session_start();

// Verificar login
if (!isset($_SESSION['usuario'])) {
    header('Location: index_1.php');
    exit;
}

require __DIR__ . '/usuarios.php'; // contiene $usuarios

$usuarioActual = $_SESSION['usuario'];
$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $passActual  = trim($_POST['password_actual'] ?? '');
    $passNueva   = trim($_POST['password_nueva'] ?? '');
    $passConfirm = trim($_POST['password_confirm'] ?? '');

    // Validaciones
    if ($passActual === '' || $passNueva === '' || $passConfirm === '') {
        $errors[] = 'Todos los campos son obligatorios.';
    }
    if ($passNueva !== $passConfirm) {
        $errors[] = 'La confirmación no coincide.';
    }
    if (!isset($usuarios[$usuarioActual]) || $usuarios[$usuarioActual] !== $passActual) {
        $errors[] = 'La contraseña actual es incorrecta.';
    }

    if (!$errors) {
        // Actualizar contraseña en el array
        $usuarios[$usuarioActual] = $passNueva;

        // Guardar en usuarios.php
        $contenido = "<?php\n\$usuarios = " . var_export($usuarios, true) . ";\n";
        file_put_contents(__DIR__ . '/usuarios.php', $contenido);

        $success = '¡Contraseña actualizada correctamente!';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<title>Cambiar contraseña</title>
<style>
    :root{
        --bg:#0f1226;
        --card:#13183a;
        --accent:#6c7cff;
        --accent-2:#43e7b5;
        --text:#e9ecff;
        --muted:#a6add6;
        --danger:#ff5d7a;
        --ok:#43e7b5;
        --radius: 16px;
    }
    body{
        margin:0; min-height:100vh; display:grid; place-items:center;
        background: radial-gradient(60vmax 60vmax at 15% 10%, rgba(108,124,255,.25), transparent 60%),
                    radial-gradient(60vmax 60vmax at 85% 90%, rgba(67,231,181,.25), transparent 60%),
                    var(--bg);
        font-family: system-ui, sans-serif; color:var(--text);
    }
    .card{
        width:min(520px, 95vw);
        background: rgba(255,255,255,.05);
        backdrop-filter: blur(8px);
        border:1px solid rgba(255,255,255,.1);
        border-radius: var(--radius);
        padding:28px;
        animation: fade .5s ease;
    }
    @keyframes fade{from{opacity:0; transform:translateY(20px)} to{opacity:1; transform:none}}
    h2{margin-top:0}
    .group{margin:18px 0; position:relative;}
    .input{
        width:100%; padding:14px; border-radius:12px;
        border:1px solid rgba(255,255,255,.2);
        background: rgba(0,0,0,.3); color:var(--text);
        outline:none; font-size:1rem;
    }
    .input:focus{border-color:var(--accent)}
    .btn{
        width:100%; padding:14px; border:none; border-radius:12px;
        background:linear-gradient(135deg,var(--accent),#4b5cff);
        color:white; font-weight:700; cursor:pointer;
        margin-top:12px;
    }
    .alert{padding:10px; border-radius:8px; margin-bottom:12px;}
    .success{background:rgba(67,231,181,.2); color:var(--ok);}
    .error{background:rgba(255,93,122,.2); color:var(--danger);}
    a{color:var(--accent-2); text-decoration:none;}
</style>
</head>
<body>
<div class="card" id="card">
    <h2>Cambiar contraseña</h2>
    <p>Usuario: <b><?= htmlspecialchars($usuarioActual) ?></b></p>

    <?php if ($success): ?>
        <div class="alert success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="alert error">
            <ul>
                <?php foreach($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="group">
            <input class="input" type="password" name="password_actual" required placeholder="Contraseña actual">
        </div>
        <div class="group">
            <input class="input" type="password" name="password_nueva" required placeholder="Nueva contraseña">
        </div>
        <div class="group">
            <input class="input" type="password" name="password_confirm" required placeholder="Confirmar nueva contraseña">
        </div>
        <button type="submit" class="btn">Guardar cambios</button>
        <p style="text-align:center;margin-top:10px;">
            <a href="portal.php">Volver al portal</a>
        </p>
    </form>
</div>
</body>
</html>
