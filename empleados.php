<?php
// Cargar conexión a la base de datos
include "conexion.php";

// Consulta SQL
$sql = "SELECT * FROM empleados";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Empleados - Trigo y Miel</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f3ee;
            margin: 0;
            padding: 0;
        }

        .titulo {
            background-color: #2e5339;
            color: white;
            padding: 25px;
            font-size: 28px;
            font-weight: bold;
            text-align: center;
            margin: 0;
        }

        .empleados-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            padding: 40px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .empleado-card {
            background: white;
            width: 300px;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: left;
        }

        .empleado-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .empleado-card h3 {
            margin: 0 0 15px 0;
            font-size: 22px;
            color: #2e5339;
            border-bottom: 2px solid #e2f8d8;
            padding-bottom: 10px;
        }

        .empleado-card p {
            margin: 12px 0;
            font-size: 15px;
            line-height: 1.4;
        }

        .empleado-card strong {
            color: #41644A;
        }

        .sueldo {
            font-weight: bold;
            color: #2c7a2c;
            font-size: 16px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #ddd;
        }

        .btn-volver {
            display: block;
            width: 200px;
            margin: 30px auto;
            background-color: #41644A;
            color: white;
            text-align: center;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .btn-volver:hover {
            background-color: #35563a;
        }

        .sin-empleados {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 18px;
            font-style: italic;
        }
    </style>
</head>

<body>

    <div class="titulo">👥 Empleados - Trigo y Miel</div>

    <div class="empleados-container">

        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>

        <div class="empleado-card">
            <h3><?php echo htmlspecialchars($row['nombre'] . " " . $row['apellido']); ?></h3>
            
            <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($row['telefono']); ?></p>
            <p><strong>Dirección:</strong> <?php echo htmlspecialchars($row['direccion']); ?></p>
            <p><strong>DNI:</strong> <?php echo htmlspecialchars($row['dni']); ?></p>
            <p class="sueldo"><strong>Sueldo:</strong> $<?php echo number_format($row['sueldo'], 2, ',', '.'); ?></p>
        </div>

        <?php
            }
        } else {
            echo '<div class="sin-empleados">No hay empleados cargados en el sistema.</div>';
        }
        
        // Cerrar conexión
        if (isset($conn)) {
            $conn->close();
        }
        ?>

    </div>

    <a href="panel.php" class="btn-volver">← Volver al Panel</a>

</body>
</html>