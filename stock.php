<?php
include("conexion.php"); // Asegúrate de que $conexion esté definida
$query = "SELECT id, nombre, descripcion, precio, imagen, apto_para, oferta FROM productos";
$resultado = mysqli_query($conexion, $query);
if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Stock de Productos</title>
    <style>
       <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f1f3ee;
        margin: 0;
        padding: 0;
        color: #333;
    }
    h2 {
        text-align: center;
        background-color: #2e5339;
        color: white;
        padding: 18px;
        margin: 0;
        font-size: 24px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .contenedor {
        width: 95%;
        max-width: 1200px;
        margin: 20px auto;
        overflow: hidden;
    }
    table {
        width: 100%;
        margin: 0 auto;
        border-collapse: collapse;
        background-color: white;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        border-radius: 8px;
        overflow: hidden;
    }
    th, td {
        padding: 12px 10px;
        text-align: center;
        border-bottom: 1px solid #e0e0e0;
    }
    th {
        background-color: #41644A;
        color: white;
        font-weight: 500;
        font-size: 14px;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    tr:hover {
        background-color: #f0f7f4;
    }
    img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #e0e0e0;
    }
    .volver {
        display: block;
        width: 180px;
        margin: 30px auto;
        background-color: #41644A;
        color: white;
        text-align: center;
        padding: 12px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .volver:hover {
        background-color: #2e5339;
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        transform: translateY(-2px);
    }
    .precio {
        font-weight: bold;
        color: #2c7a2c;
    }
    .apto-si {
        color: #2c7a2c;
        font-weight: bold;
    }
    .apto-no {
        color: #d32f2f;
        font-weight: bold;
    }
    .oferta-si {
        color: #1976D2;
        font-weight: bold;
    }
    .sin-stock {
        text-align: center;
        padding: 40px;
        color: #666;
        font-style: italic;
        grid-column: 1 / -1;
    }
</style>

    </style>
</head>
<body>
<h2>Stock de Productos</h2>
<table>
    <tr>
        <th>Foto</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Precio</th>
        <th>Apto para</th>
        <th>Oferta</th>
    </tr>
    <?php
    if (mysqli_num_rows($resultado) > 0) {
        while($fila = mysqli_fetch_assoc($resultado)) {
    ?>
    <tr>
        <td>
            <?php
            $imagen = !empty($fila['imagen']) ? $fila['imagen'] : 'avena.png';
            $ruta_imagen = 'imagenes/' . urlencode($imagen);
            if (file_exists($ruta_imagen)) {
                echo "<img src='$ruta_imagen' alt='{$fila['nombre']}'>";
            } else {
                echo "<img src='imagenes/sin-imagen.png' alt='Sin imagen'>";
            }
            ?>
        </td>
        <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
        <td><?php echo htmlspecialchars($fila['descripcion']); ?></td>
        <td>$<?php echo number_format($fila['precio'], 2, ',', '.'); ?></td>
        <td><?php echo $fila['apto_para'] == 1 ? 'Sí' : 'No'; ?></td>
        <td><?php echo $fila['oferta'] == 1 ? 'Sí' : 'No'; ?></td>
    </tr>
    <?php
        }
    } else {
        echo "<tr><td colspan='6'>No hay productos en stock.</td></tr>";
    }
    ?>
</table>
<a href="panel.php" class="volver">Volver al Panel</a>
</body>
</html>
