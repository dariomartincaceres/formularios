<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario con MySQLi</title>
    <style>.error { color: red; } .success { color: green; }</style>
</head>
<body>

<?php
$nombre = $email = "";
$nombreErr = $emailErr = "";
$mensaje = "";

// Configuración de conexión
$conn = new mysqli("localhost", "martyn", "abc678", "formulario_db");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validaciones
    if (empty($_POST["nombre"])) {
        $nombreErr = "Nombre es obligatorio.";
    } else {
        $nombre = $conn->real_escape_string(trim($_POST["nombre"]));
    }

    if (empty($_POST["email"])) {
        $emailErr = "Correo es obligatorio.";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Correo inválido.";
    } else {
        $email = $conn->real_escape_string(trim($_POST["email"]));
    }

    // Si todo está bien
    if (empty($nombreErr) && empty($emailErr)) {
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nombre, $email);

        if ($stmt->execute()) {
            $mensaje = "✅ Usuario registrado correctamente.";
            $nombre = $email = "";
        } else {
            if ($stmt->errno == 1062) {
                $emailErr = "⚠️ Este correo ya está registrado.";
            } else {
                $mensaje = "❌ Error al registrar: " . $stmt->error;
            }
        }
        $stmt->close();
    }
}
?>

<h2>Registro con MySQLi</h2>

<?php if ($mensaje): ?>
    <p><?= $mensaje ?></p>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
    Nombre:<br>
    <input type="text" name="nombre" value="<?= $nombre ?>"><br>
    <span class="error"><?= $nombreErr ?></span><br><br>

    Correo:<br>
    <input type="email" name="email" value="<?= $email ?>"><br>
    <span class="error"><?= $emailErr ?></span><br><br>

    <input type="submit" value="Registrar">
</form>

<hr>

<h3>Usuarios Registrados</h3>
<table border="1">
    <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Fecha</th></tr>
    <?php
    $resultado = $conn->query("SELECT * FROM usuarios ORDER BY fecha_registro DESC");
    while ($fila = $resultado->fetch_assoc()):
    ?>
    <tr>
        <td><?= $fila['id'] ?></td>
        <td><?= htmlspecialchars($fila['nombre']) ?></td>
        <td><?= htmlspecialchars($fila['email']) ?></td>
        <td><?= $fila['fecha_registro'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php $conn->close(); ?>

</body>
</html>