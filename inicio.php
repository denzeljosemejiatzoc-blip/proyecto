<?php
// Conexión con manejo de errores
$conexion = new mysqli("localhost", "root", "", "proyecto");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Preparar la consulta (aunque no tenga parámetros)
$stmt = $conexion->prepare("SELECT Producto, Precio, Existencias, Categoria, Marca FROM Inventario");
$stmt->execute();
$resultado = $stmt->get_result();
?>
<html>
<head>
    <title>Juegos Disponibles</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <h2>Inventario de Videojuegos</h2>
    <table>
        <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Existencias</th>
            <th>Categoría</th>
            <th>Marca</th>
        </tr>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($fila["Producto"]) ?></td>
            <td>Q.<?= htmlspecialchars($fila["Precio"]) ?></td>
            <td><?= htmlspecialchars($fila["Existencias"]) ?></td>
            <td><?= htmlspecialchars($fila["Categoria"]) ?></td>
            <td><?= htmlspecialchars($fila["Marca"]) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <button class="explore-button" onclick="location.href='login.php'">Ingresar</button>
</div>
</body>
</html>
<?php
$stmt->close();
$conexion->close();
?>
