<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario Básico en PHP</title>
</head>
<body>

    <?php
    // Verificar si el formulario fue enviado
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Recoger los datos del formulario
        $nombre = $_POST["nombre"];
        $email = $_POST["email"];

        // Mostrar los datos recibidos
        echo "<h2>Datos Recibidos:</h2>";
        echo "Nombre: " . htmlspecialchars($nombre) . "<br>";
        echo "Correo Electrónico: " . htmlspecialchars($email) . "<br><br>";
    }
    ?>

    <h2>Formulario de Registro</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        Nombre: <br>
        <input type="text" name="nombre"><br><br>

        Correo Electrónico: <br>
        <input type="email" name="email"><br><br>

        <input type="submit" value="Enviar">
    </form>

</body>
</html>