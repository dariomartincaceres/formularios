<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario con PDO</title>
    <style>.error { color: red; } .success { color: green; }</style>
</head>
<body>

<?php
$nombre = $email = "";
$nombreErr = $emailErr = "";
$mensaje = "";

try {
    // Configuración de conexión
    $dsn = "mysql:host=localhost;dbname=formulario_db;charset=utf8";
    $usuario = "martyn";
    $contrasena = "abc678";

    $pdo = new PDO($dsn, $usuario, $contrasena);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Validaciones
        if (empty($_POST["nombre"])) {
            $nombreErr = "Nombre es obligatorio.";
        } else {
            $nombre = trim($_POST["nombre"]);
        }

        if (empty($_POST["email"])) {
            $emailErr = "Correo es obligatorio.";
        } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Correo inválido.";
        } else {
            $email = trim($_POST["email"]);
        }

        // Si todo está bien
        if (empty($nombreErr) && empty($emailErr)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email) VALUES (?, ?)");
                $stmt->execute([$nombre, $email]);
                $mensaje = "✅ Usuario registrado correctamente.";
                $nombre = $email = ""; // Limpiar campos
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    $emailErr = "⚠️ Este correo ya está registrado.";
                } else {
                    $mensaje = "❌ Error al registrar usuario: " . $e->getMessage();
                }
            }
        }
    }

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>

<h2>Registro con PDO</h2>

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
    $usuarios = $pdo->query("SELECT * FROM usuarios ORDER BY fecha_registro DESC");
    foreach ($usuarios as $fila):
    ?>
    <tr>
        <td><?= $fila['id'] ?></td>
        <td><?= htmlspecialchars($fila['nombre']) ?></td>
        <td><?= htmlspecialchars($fila['email']) ?></td>
        <td><?= $fila['fecha_registro'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>