<?php
session_start();
include "conexion.php";

if ($_SESSION['rol'] != 'profesor') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Profesor</title>
</head>
<body>
    <h2>Bienvenido Profesor <?php echo $_SESSION['usuario']; ?></h2>

    <form action="profesor.php" method="POST">
        <label for="estudiante">Seleccione un estudiante:</label>
        <select name="estudiante" id="estudiante">
            <?php
            $result = mysqli_query($conexion, "SELECT usuario FROM archivos GROUP BY usuario");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='".$row['usuario']."'>".$row['usuario']."</option>";
            }
            ?>
        </select>
        <input type="submit" name="seleccionar" value="Ver archivos">
    </form>

    <?php
    if (isset($_POST['seleccionar'])) {
        $usuario = $_POST['estudiante'];

        echo "<h3>Archivos subidos por $usuario</h3>";

        $query = "SELECT * FROM archivos WHERE usuario='$usuario' ORDER BY fecha_subida DESC";
        $result = mysqli_query($conexion, $query);

        if (mysqli_num_rows($result) > 0) {
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>Archivo</th><th>Materia</th><th>Grupo</th><th>Fecha subida</th><th>Nota</th><th>Comentario</th><th>Acción</th></tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td><a href='".$row['ruta']."' target='_blank'>".$row['nombre']."</a></td>";
                echo "<td>".$row['materia']."</td>";
                echo "<td>".$row['grupo']."</td>";
                echo "<td>".$row['fecha_subida']."</td>";
                echo "<form method='POST' action='profesor.php'>";
                echo "<td><input type='number' step='0.01' name='nota' value='".($row['nota'] ?? '')."' min='0' max='5'></td>";
                echo "<td><input type='text' name='feedback' value='".($row['feedback'] ?? '')."'></td>";
                echo "<td>
                        <input type='hidden' name='archivo_id' value='".$row['id']."'>
                        <input type='submit' name='guardar' value='Guardar'>
                      </td>";
                echo "</form>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "<p>No hay archivos subidos por este estudiante.</p>";
        }
    }

    // Guardar nota y feedback
    if (isset($_POST['guardar'])) {
        $archivo_id = (int)$_POST['archivo_id'];
        $nota = $_POST['nota'] !== '' ? (float)$_POST['nota'] : null;
        $feedback = trim($_POST['feedback']);

        $stmt = $conexion->prepare("UPDATE archivos SET nota=?, feedback=? WHERE id=?");
        $stmt->bind_param("dsi", $nota, $feedback, $archivo_id);

        if ($stmt->execute()) {
            echo "<p>✅ Nota y comentario guardados correctamente.</p>";
        } else {
            echo "<p>❌ Error al guardar.</p>";
        }
    }
    ?>
</body>
</html>

