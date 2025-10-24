<?php
session_start();

// Si ya hay sesión iniciada, redirigir
if (isset($_SESSION["usuario"])) {
    header("Location: formulario.php");
    exit();
}

// Conexión segura con manejo de errores
$conexion = new mysqli("localhost", "root", "", "proyecto");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Generar token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar token CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("<div style='color:red;'>Solicitud inválida (CSRF detectado).</div>");
    }

    // Sanitizar entradas
    $correo = filter_var(trim($_POST["correo"]), FILTER_SANITIZE_EMAIL);
    $clave = trim($_POST["clave"]);

    // Preparar la consulta segura SOLO por correo
    $stmt = $conexion->prepare("SELECT Clave FROM Registro WHERE Correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();

        // Verificar la contraseña encriptada
        if (password_verify($clave, $fila["Clave"])) {
            // Regenerar ID de sesión (prevención de fijación de sesión)
            session_regenerate_id(true);
            $_SESSION["usuario"] = $correo;
            header("Location: formulario.php");
            exit();
        } else {
            $mensaje = "Correo o clave incorrectos.";
        }
    } else {
        $mensaje = "Correo o clave incorrectos.";
    }

    $stmt->close();
}
$conexion->close();
?>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style2.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="form-container">
    <h2>Iniciar Sesión</h2>
    <?php if (!empty($mensaje)): ?>
        <div style="color:red;"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        
        <input type="email" name="correo" placeholder="Ingrese su correo" required><br><br>
        <input type="password" name="clave" placeholder="Ingrese su contraseña" required><br><br>
        <button type="submit" class="btn btn-primary">Ingresar</button><br><br>

        <a class="btn btn-success" href="inicio.php" role="button">Ir al Inicio</a>
        <a class="btn btn-success" href="ingresoU.php" role="button">Registrarse</a>
    </form>
</div>
</body>
</html>
