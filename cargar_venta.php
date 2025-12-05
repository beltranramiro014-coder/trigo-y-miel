<?php
include("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cargar Venta</title>
</head>
<body>

<h2>Cargar Nueva Venta</h2>

<form action="guardar_venta.php" method="POST">

    <label>Producto:</label><br>
    <input type="text" name="producto" required><br><br>

    <label>Monto:</label><br>
    <input type="number" step="0.01" name="monto" required><br><br>

    <label>Método de Pago:</label><br>
    <select name="metodo_pago" required>
        <option value="efectivo">Efectivo</option>
        <option value="tarjeta credito">Tarjeta Crédito</option>
        <option value="tarjeta debito">Tarjeta Débito</option>
        <option value="transferencia">Transferencia</option>
    </select>
    <br><br>

    <button type="submit">Guardar Venta</button>
</form>

</body>
</html>
