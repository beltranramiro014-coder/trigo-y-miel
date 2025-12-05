<?php
// 💻 Bloque 1: Conexión y Lógica PHP
// ====================================================================

$conn = new mysqli("localhost", "root", "", "trigo_y_miel4");

// Verificación de conexión
if ($conn->connect_error) { 
    // Si la conexión falla, detiene el script
    die("Error: " . $conn->connect_error); 
}

// Inicialización de variables del formulario
$id = "";
$nombre = "";
$productos = "";
$dia_hora = "";

// 📝 EDITAR (Lógica GET)
// --------------------------------------------------------------------
if (isset($_GET['editar'])) {
    // Si la URL tiene '?editar=X', carga los datos del proveedor X
    $id = intval($_GET['editar']);
    $res = $conn->query("SELECT * FROM proveedores WHERE id=$id");

    if ($res->num_rows > 0) {
        $fila = $res->fetch_assoc();
        // Asigna los valores de la base de datos a las variables para que se muestren en el formulario
        $nombre = $fila['nombre'];
        $productos = $fila['productos'];
        $dia_hora = $fila['dia_hora'];
    }
}

// 💾 GUARDAR (Lógica POST - Insertar o Actualizar)
// --------------------------------------------------------------------
if (isset($_POST['guardar'])) {
    // 1. Captura de datos del formulario enviado
    $nombre = $_POST['nombre'];
    $productos = $_POST['productos'];
    $dia_hora = $_POST['dia_hora'];

    // 2. Comprobación del ID para determinar la operación
    if ($_POST['id'] == "") {
        // ID vacío -> es una **INSERCIÓN** (nuevo proveedor)
        $conn->query("INSERT INTO proveedores (nombre, productos, dia_hora)
                      VALUES ('$nombre','$productos','$dia_hora')");
    } else {
        // ID presente -> es una **ACTUALIZACIÓN** (proveedor existente)
        $id_edit = intval($_POST['id']);
        $conn->query("UPDATE proveedores SET 
                      nombre='$nombre',
                      productos='$productos',
                      dia_hora='$dia_hora'
                      WHERE id=$id_edit");
    }

    // 3. Redirección
    header("Location: proveedores.php");
    exit; // Detiene el script
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agregar/Editar Proveedor</title>

<style>
body { font-family: Arial; background: #f2f2f2; padding: 20px; }
form { background: white; padding: 20px; border-radius: 8px; width: 350px; margin: auto; }
input, textarea { width: 100%; padding: 8px; margin-bottom: 12px; box-sizing: border-box; }
label { display: block; margin-bottom: 5px; font-weight: bold; }
button { padding: 8px 12px; background: green; color: white; border: none; border-radius: 4px; cursor: pointer; }
</style>
</head>

<body>

<h2><?= isset($_GET['editar']) ? "Editar Proveedor" : "Agregar Proveedor" ?></h2>

<form method="POST">

    <input type="hidden" name="id" value="<?= $id ?>">

    <label>Nombre del proveedor:</label>
    <input type="text" name="nombre" required value="<?= $nombre ?>">

    <label>Productos que trae:</label>
    <textarea name="productos" required><?= $productos ?></textarea>

    <label>Día y hora de entrega:</label>
    <input type="text" name="dia_hora" required value="<?= $dia_hora ?>">

    <button type="submit" name="guardar">Guardar</button>
</form>

</body>
</html>