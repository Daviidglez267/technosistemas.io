<?php
session_start();
include __DIR__ . "/../db.php";

if (isset($_POST['usuario'], $_POST['password'])) {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT usuario, password, rol FROM usuarios WHERE usuario = ?");
    $stmt->execute([$usuario]);
    $fila = $stmt->fetch();

    if ($fila) {
        if (password_verify($password, $fila['password'])) {
            $_SESSION['usuario'] = $fila['usuario'];
            $_SESSION['rol'] = strtolower($fila['rol']); // minúscula segura

            if ($_SESSION['rol'] === 'profesor') {
                header("Location: profesor.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login Seguro</title>
</head>
<body>
<h2>🔑 Iniciar Sesión</h2>
<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="POST">
    Usuario: <input type="text" name="usuario" required><br><br>
    Contraseña: <input type="password" name="password" required><br><br>
    <button type="submit">Ingresar</button>
</form>
</body>
</html>
