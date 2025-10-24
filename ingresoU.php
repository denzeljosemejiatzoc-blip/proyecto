<?php
// Conexión segura
$conexion = new mysqli("127.0.0.1", "root", "", "proyecto");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuarios</title>
    <link rel="stylesheet" href="U.css">
</head>
<body>
    <button class="explore-button" onclick="location.href='login.php'">Volver al Login</button>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Sanitizar entradas
        $Nombre   = htmlspecialchars(trim($_POST['Nombre']));
        $Telefono = preg_replace('/[^0-9]/', '', $_POST['Telefono']); // Solo números
        $Correo   = filter_var(trim($_POST['Correo']), FILTER_SANITIZE_EMAIL);
        $Clave    = trim($_POST['Clave']);

        // Encriptar la contraseña
        $ClaveSegura = password_hash($Clave, PASSWORD_DEFAULT);

        // Preparar consulta segura
        $stmt = $conexion->prepare("INSERT INTO Registro (Nombre, Telefono, Correo, Clave) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $Nombre, $Telefono, $Correo, $ClaveSegura);

        if ($stmt->execute()) {
            echo "<div style='color:green;'>Usuario registrado exitosamente.</div>";
        } else {
            echo "<div style='color:red;'>Error: " . $stmt->error . "</div>";
        }

        $stmt->close();
    }
    ?>

    <h2>Ingresar datos del Usuario</h2>
    <form method="POST">
        <label>Nombre:</label><br>
        <input type="text" name="Nombre" required><br><br>

        <label>Teléfono:</label><br>
        <input type="number" name="Telefono" required><br><br>

        <label>Correo:</label><br>
        <input type="email" name="Correo" required><br><br>

        <label>Contraseña:</label><br>
        <input type="password" name="Clave" required><br><br>

        <input type="submit" value="Registrar Usuario">
    </form>
</body>
</html>
