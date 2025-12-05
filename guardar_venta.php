<?php
include("conexion.php");

// Recibe datos del formulario
$producto = $_POST['producto'];
$monto = $_POST['monto'];
$metodo = $_POST['metodo_pago'];
$fecha = date("Y-m-d H:i:s");

// Inserta en la tabla venta
$query = "INSERT INTO venta (producto, monto, metodo_pago, fecha) 
          VALUES ('$producto', '$monto', '$metodo', '$fecha')";

mysqli_query($conexion, $query);

// Vuelve al panel de ganancias
header("Location: ganancias.php");
exit;
?>
