<?php
$conn = new mysqli("localhost", "root", "", "trigo_y_miel4");
if ($conn->connect_error) { die("Error: " . $conn->connect_error); }

// ELIMINAR
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $conn->query("DELETE FROM proveedores WHERE id=$id");
    header("Location: proveedores.php");
    exit;
}

// OBTENER LISTA
$result = $conn->query("SELECT * FROM proveedores ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Proveedores</title>
<style>
body { font-family: Arial; background: #f2f2f2; padding: 20px; }
table { width: 100%; border-collapse: collapse; background: white; }
th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
th { background: #ddd; }
.boton { padding: 6px 12px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; }
.boton:hover { background: #0056b3; }
.boton-rojo { background: #dc3545; }
.boton-rojo:hover { background: #a71d2a; }
</style>
</head>

<body>

<h2>📦 Proveedores</h2>
<a class="boton" href="proveedores_form.php">➕ Agregar Proveedor</a>
<br><br>

<table>
    <tr>
        <th>Proveedor</th>
        <th>Productos</th</th>
        <th>Día y Hora de Entrega</th>
        <th>Acciones</th>
    </tr>

    <?php while ($fila = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $fila['nombre'] ?></td>
            <td><?= $fila['productos'] ?></td>
            <td><?= $fila['dia_hora'] ?></td>
            <td>
                <a class="boton" href="proveedores_form.php?editar=<?= $fila['id'] ?>">✏ Editar</a>
                <a class="boton boton-rojo" 
                   href="proveedores.php?eliminar=<?= $fila['id'] ?>"
                   onclick="return confirm('¿Eliminar proveedor?');">
                   🗑 Eliminar
                </a>
            </td>
        </tr>
    <?php endwhile; ?>

</table>

</body>
</html>
