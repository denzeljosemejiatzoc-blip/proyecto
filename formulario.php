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
    <title>Ingresar Juegos</title>
    <link rel="stylesheet" href="formulario.css">
</head>
<body>
    <button class="explore-button" onclick="location.href='logout.php'">Cerrar Sesión</button>
    
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Sanitizar entradas
        $Producto   = htmlspecialchars(trim($_POST['Producto']));
        $Precio     = floatval($_POST['Precio']); // convierte a número
        $Existencias= intval($_POST['Existencias']);
        $Categoria  = htmlspecialchars(trim($_POST['Categoria']));
        $Marca      = htmlspecialchars(trim($_POST['Marca']));

        // Preparar consulta segura
        $stmt = $conexion->prepare("INSERT INTO Inventario (Producto, Precio, Existencias, Categoria, Marca) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdiss", $Producto, $Precio, $Existencias, $Categoria, $Marca); 
        // "sdiss" significa: string, double, integer, string, string

        if ($stmt->execute()) {
            echo "<div style='color:green;'>Nuevo juego registrado exitosamente.</div>";
        } else {
            echo "<div style='color:red;'>Error al registrar: " . $stmt->error . "</div>";
        }

        $stmt->close();
    }
    ?>

    <h2>Ingresar un nuevo Juego</h2>
    <div class="form-container">
        <form method="POST">
            <label>Juego:</label><br>
            <input type="text" name="Producto" required><br><br>

            <label>Precio:</label><br>
            <input type="number" step="0.01" name="Precio" required><br><br>

            <label>Cantidad Ingresada:</label><br>
            <input type="number" name="Existencias" required><br><br>

            <label>Categoria:</label><br>
            <input type="text" name="Categoria" required><br><br>

            <label>Marca:</label><br>
            <input type="text" name="Marca" required><br><br>

            <input type="submit" value="Ingresar Juego">
        </form>
    </div>

    <h2>Lista de Juegos</h2>
    <table border="1">
        <tr>
            <th>Juego</th>
            <th>Precio</th>
            <th>Existencias</th>
            <th>Categoria</th>
            <th>Marca</th>
        </tr>
        <?php
        $sql = "SELECT * FROM Inventario";
        $resultado = $conexion->query($sql);

        if ($resultado && $resultado->num_rows > 0) {
            while ($fila = $resultado->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['Producto']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['Precio']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['Existencias']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['Categoria']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['Marca']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No hay juegos registrados.</td></tr>";
        }
        ?>
    </table>

</body>
</html>
