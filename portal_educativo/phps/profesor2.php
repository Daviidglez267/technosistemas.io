<?php
session_start();
include "conexion.php";

// Verificar si el usuario es un profesor y tiene permiso
if ($_SESSION['rol'] != 'profesor') {
    header("Location: index.php");
    exit();
}

// Asignar un nombre de profesor para diferenciar
$profesor_nombre = "Profesor " . $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Profesor - <?php echo htmlspecialchars($profesor_nombre); ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { color: #2C3E50; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f4f4f4; }
        input[type="number"], input[type="text"] { width: 100%; padding: 5px; }
        .btn { padding: 8px 12px; background-color: #2980b9; color: #fff; border: none; cursor: pointer; }
        .btn:hover { background-color: #3498db; }
        .mensaje { margin-top: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Bienvenido <?php echo htmlspecialchars($profesor_nombre); ?></h2>

    <form method="POST" action="">
        <label for="estudiante">Selecciona un estudiante:</label>
        <select name="estudiante" id="estudiante" required>
            <?php
            $consultaEstudiantes = mysqli_query($conexion, "SELECT DISTINCT usuario FROM archivos");
            while ($est = mysqli_fetch_assoc($consultaEstudiantes)) {
                echo "<option value='" . $est['usuario'] . "'>" . $est['usuario'] . "</option>";
            }
            ?>
        </select>
        <button type="submit" name="ver_archivos" class="btn">Ver archivos</button>
    </form>

    <?php
    if (isset($_POST['ver_archivos'])) {
        $usuario_estudiante = $_POST['estudiante'];
        echo "<h3>Archivos subidos por <em>$usuario_estudiante</em></h3>";

        $sql = "SELECT * FROM archivos WHERE usuario='$usuario_estudiante' ORDER BY fecha_subida DESC";
        $resultado = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            echo "<table>";
            echo "<thead>
                    <tr>
                        <th>Archivo</th>
                        <th>Materia</th>
                        <th>Grupo</th>
                        <th>Fecha subida</th>
                        <th>Nota</th>
                        <th>Comentario</th>
                        <th>Acción</th>
                    </tr>
                  </thead><tbody>";
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td><a href='".$fila['ruta']."' target='_blank'>".$fila['nombre']."</a></td>";
                echo "<td>".$fila['materia']."</td>";
                echo "<td>".$fila['grupo']."</td>";
                echo "<td>".$fila['fecha_subida']."</td>";
                // Formulario para editar nota y comentario
                echo "<form method='POST' action=''>";
                echo "<td><input type='number' name='nota' step='0.01' min='0' max='5' value='".($fila['nota'] ?? '')."'></td>";
                echo "<td><input type='text' name='feedback' value='".($fila['feedback'] ?? '')."'></td>";
                echo "<td>
                        <input type='hidden' name='archivo_id' value='".$fila['id']."'>
                        <button type='submit' name='guardar' class='btn'>Guardar</button>
                      </td>";
                echo "</form>";
                echo "</tr>";
            }
            echo "</tbody></table>";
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
            echo "<p class='mensaje'>✅ Datos guardados correctamente.</p>";
        } else {
            echo "<p class='mensaje'>❌ Error al guardar.</p>";
        }
        $stmt->close();
    }
    ?>
</body>
</html>