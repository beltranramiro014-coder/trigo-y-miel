<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}

// Lista de productos (ejemplo)
$productos = [
    ["nombre" => "Aceite de Oliva", "precio" => 1200, "oferta" => true, "imagen" => "imagenes/aceite_oliva.jpg"],
    ["nombre" => "Miel", "precio" => 800, "oferta" => false, "imagen" => "imagenes/miel.jpg"],
    ["nombre" => "Granola", "precio" => 950, "oferta" => true, "imagen" => "imagenes/granola.jpg"],
    ["nombre" => "Yerba Orgánica", "precio" => 700, "oferta" => true, "imagen" => "imagenes/yerba_organica.jpg"],
];

$ofertas = array_filter($productos, fn($p) => $p["oferta"]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos.css">
    <title>Novedades - Trigo y Miel</title>
    <script>
        function toggleMenu() {
            document.getElementById("sidebar").classList.toggle("active");
        }
    </script>
    <style>
        .btn-cargar {
            background-color: #2196F3;
            color: #fff;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            margin: 15px;
            display: inline-block;
        }

        .btn-cargar:hover {
            background-color: #1976D2;
        }

        .barra-novedades {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<!-- Botón menú hamburguesa -->
<div class="menu-toggle" onclick="toggleMenu()">&#9776;</div>

<!-- Dashboard lateral -->
<nav id="sidebar">
  <ul>
    <li><a href="index.php">Inicio</a></li>
    <li><a href="productos.php">Productos</a></li>
    <li><a href="novedades.php">Novedades</a></li>
    <li><a href="login.php">Login</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</nav>

<header>
    <h1>Trigo y Miel</h1>
    <p>Ofertas y Novedades</p>
</header>

<div class="barra-novedades">
    <a href="#" class="btn-cargar" onclick="return false;">➕ Cargar producto</a>
</div>

<div class="productos">
    <?php if (count($ofertas) > 0): ?>
        <?php foreach ($ofertas as $producto): ?>
            <div class="producto">
                <img src="<?= $producto["imagen"] ?>" alt="<?= $producto["nombre"] ?>">
                <h3><?= $producto["nombre"] ?></h3>
                <p><strong>Precio:</strong> $<?= number_format($producto["precio"], 2) ?></p>
                <p style="color: #e67e22; font-weight: bold;">🔥 En oferta 🔥</p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No hay ofertas disponibles en este momento.</p>
    <?php endif; ?>
</div>

<a href="productos.php" class="btn-volver">← Volver a productos</a>

</body>
</html>
