<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Principal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f3f3;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        main {
            padding: 30px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .card {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            width: 200px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            text-align: center;
            transition: transform 0.3s;
        }
        .card:hover {
            transform: scale(1.05);
        }
        .card a {
            text-decoration: none;
            color: #3498db;
            font-weight: bold;
        }
        footer {
            margin-top: 40px;
            padding: 20px;
            text-align: center;
            background-color: #ecf0f1;
            font-size: 14px;
        }
    </style>
</head>
<body>

<header>
    <h1>Panel de Administración</h1>
</header>

<main>
    <div class="card">
        <h3>productos</h3>
        <a href="productos.php">Ver</a>
    </div>
    <div class="card">
        <h3>stock</h3>
        <a href="stock.php">Ver</a>
    </div>
    <div class="card">
        <h3>proveedores</h3>
        <a href="proveedores.php">Ver</a>
    </div>
    <div class="card">
        <h3>ganancias</h3>
        <a href="ganancias.php">Ver</a>
    </div>
    <div class="card">
        <h3>empleados</h3>
        <a href="empleados.php">Ver</a>
    </div>
    <!-- Agregá más tarjetas según tus necesidades -->
</main>

<footer>
    © 2025 Escuela Técnica N-1 Raul Scalabrini - Santa Teresita calle 104 y 124. 
</footer>

</body>
</html>