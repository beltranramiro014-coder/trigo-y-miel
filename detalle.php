<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$conexion = new mysqli("localhost", "root", "", "trigoymiel4");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Verificar si llega un ID de producto
if (!isset($_GET['id'])) {
    echo "Producto no encontrado.";
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM productos WHERE id = $id LIMIT 1";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $producto = $resultado->fetch_assoc();
} else {
    echo "Producto no encontrado.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $producto['nombre']; ?> - Trigo y Miel</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="detalle-contenedor">
        <h1><?php echo $producto['nombre']; ?></h1>
        <img src="imagenes/<?php echo $producto['imagen']; ?>" alt="<?php echo $producto['nombre']; ?>">
        <p><strong>Precio:</strong> $<?php echo number_format($producto['precio'], 2); ?></p>
        <p><strong>Descripción:</strong> <?php echo $producto['descripcion']; ?></p>
        <p><strong>Apto para:</strong> <?php echo $producto['apto_para']; ?></p>
        <br>
        <a href="productos.php">⬅ Volver a productos</a>
    </div>
</body>
</html>
