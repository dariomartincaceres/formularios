<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario Básico con PHP y MySQL</title>
</head>
<body>

<?php
$nombreErr = $emailErr = "";
$nombre = $email = "";

// Configuración de conexión a la base de datos
$host = "localhost";       // Host de la BD
$user = "martyn";            // Usuario por defecto en WAMP
$password = "abc678";            // Contraseña vacía en WAMP
$dbname = "formulario_db"; // Nombre de la base de datos

$conn = new mysqli($host, $user, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Procesar formulario cuando se envíe
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar nombre
    if (empty($_POST["nombre"])) {
        $nombreErr = "El nombre es obligatorio.";
    } else {
        $nombre = trim($_POST["nombre"]);
    }

    // Validar correo electrónico
    if (empty($_POST["email"])) {
        $emailErr = "El correo es obligatorio.";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Formato de correo inválido.";
    } else {
        $email = trim($_POST["email"]);
    }

    // Si no hay errores, insertar en la base de datos
    if (empty($nombreErr) && empty($emailErr)) {
        // Preparar consulta
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nombre, $email);

        // Ejecutar y verificar
        if ($stmt->execute()) {
            echo "<p style='color:green;'>Datos guardados correctamente.</p>";
        } else {
            echo "<p style='color:red;'>Error al guardar los datos: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }
}
$conn->close();
?>


<h2>Formulario de Registro</h2>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    Nombre:<br>
    <input type="text" name="nombre" value="<?php echo $nombre; ?>"><br>
    <span style="color:red;"><?php echo $nombreErr; ?></span><br>

    Correo Electrónico:<br>
    <input type="email" name="email" value="<?php echo $email; ?>"><br>
    <span style="color:red;"><?php echo $emailErr; ?></span><br><br>

    <input type="submit" value="Registrar">
</form>
<!-- Script para volver a la página anterior después de 5 segundos -->
<script>
    setTimeout(function() {
        window.history.back(); // Vuelve a la página anterior
    }, 5000); // 5000 milisegundos = 5 segundos
</script>
</body>
</html>