<?php
$conexion = new mysqli("localhost", "root", "", "trigo_y_miel4");
$conexion->set_charset("utf8");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Consulta SQL corregida
$sql = "
    SELECT
        id,
        monto,
        COALESCE(metodo, '') AS metodo,
        fecha,
        DATE_FORMAT(hora, '%H:%i') AS hora
    FROM ganancias
    ORDER BY fecha DESC, hora DESC
";
$result = $conexion->query($sql);
if ($result === false) {
    die("Error en la consulta: " . $conexion->error);
}

// Calcular total y guardar resultados
$total_dia = 0;
$ganancias = [];
while ($row = $result->fetch_assoc()) {
    $ganancias[] = $row;
    $total_dia += floatval($row['monto']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Ganancias - Trigo y Miel</title>
<style>
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f1f3ee; margin:0; padding:0; color:#333; }
    .titulo { background-color: #2e5339; color: white; padding: 18px; font-size: 22px; font-weight: bold; text-align: center; margin: 0; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .total { background-color: #4caf50; color: white; padding: 15px; text-align: center; font-size: 18px; font-weight: bold; margin-bottom: 20px; }
    .ganancias-container { width: 95%; max-width: 1200px; margin: 20px auto; overflow: hidden; }
    table { width: 100%; margin: 0 auto; border-collapse: collapse; background-color: white; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
    th, td { padding: 12px 10px; text-align: center; border-bottom: 1px solid #e0e0e0; }
    th { background-color: #41644A; color: white; font-weight: 500; font-size: 14px; }
    tr:nth-child(even) { background-color: #f9f9f9; }
    tr:hover { background-color: #f0f7f4; }
    .btn-volver { display: block; width: 200px; margin: 30px auto; background-color: #41644A; color: white; text-align: center; padding: 12px; border-radius: 8px; text-decoration: none; font-weight: bold; transition: background-color 0.3s, transform 0.2s; }
    .btn-volver:hover { background-color: #2e5339; transform: translateY(-2px); }
    .sin-ganancias { text-align: center; padding: 40px; color: #666; font-style: italic; }
    .fecha-hora { font-family: monospace; font-size: 14px; color: #555; }
</style>
</head>
<body>
    <div class="titulo">💰 Historial de Ganancias</div>
    <div class="ganancias-container">
        <div class="total">
            Ganancia total: <strong>$<?php echo number_format($total_dia, 2, ',', '.'); ?></strong>
        </div>
        <table>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Método de pago</th>
                <th>Monto</th>
            </tr>
            <?php if (!empty($ganancias)): ?>
                <?php foreach ($ganancias as $g): ?>
                <tr>
                    <td><?php echo htmlspecialchars($g['id']); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($g['fecha'])); ?></td>
                    <td class="fecha-hora"><?php echo htmlspecialchars($g['hora']); ?></td>
                    <td>
                        <?php
                        $metodo = !empty($g['metodo']) ? htmlspecialchars(ucfirst(strtolower($g['metodo']))) : '—';
                        echo $metodo;
                        ?>
                    </td>
                    <td>$<?php echo number_format($g['monto'], 2, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="sin-ganancias">
                        No hay ganancias registradas.
                    </td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
    <a href="panel.php" class="btn-volver">← Volver al Panel</a>
</body>
</html>
<?php
$conexion->close();
?>
