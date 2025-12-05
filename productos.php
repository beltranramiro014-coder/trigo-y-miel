<?php
session_start(); // Inicia la sesión para saber si el usuario está logueado

if (!isset($_SESSION["usuario"])) { // Si NO hay un usuario guardado en sesión
    header("Location: index.php"); // Redirige al login (index.php)
    exit(); // Termina la ejecución del script
}

// Lista de productos 
$productos = [
    ["nombre" => "Quinoa", "precio" => 4.50, "imagen" => "imagenes/quinoa.jpg"],
    ["nombre" => "Granola", "precio" => 3.20, "imagen" => "imagenes/granola.jpg"],
    ["nombre" => "Aceite de Oliva", "precio" => 8.00, "imagen" => "imagenes/aceite_oliva.jpg"],
    ["nombre" => "Miel", "precio" => 6.75, "imagen" => "imagenes/miel.jpg"],
    ["nombre" => "Frutos Secos", "precio" => 5.50, "imagen" => "imagenes/frutos_secos.jpg"],
    ["nombre" => "Semillas", "precio" => 2.80, "imagen" => "imagenes/semillas.jpg"],
    ["nombre" => "Yerba Orgánica", "precio" => 4.00, "imagen" => "imagenes/yerba_organica.jpg"],
];

// Captura lo que el usuario escribe en la barra de búsqueda
$busqueda = isset($_GET["buscar"]) ? strtolower($_GET["buscar"]) : ""; // Convierte a minúsculas para comparar mejor
$filtrados = []; // Aquí guardaremos los productos que coincidan

if ($busqueda !== "") { // Si el usuario escribió algo
    foreach ($productos as $p) { // Recorre todos los productos
        if (strpos(strtolower($p["nombre"]), $busqueda) !== false) { 
            
            $filtrados[] = $p;
        }
    }
} else {
    $filtrados = $productos; // Si no buscó nada, muestra todos los productos
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> <!-- Para que los acentos y caracteres especiales se vean bien -->
    <title>Productos - Trigo y Miel</title>
    <link rel="stylesheet" href="estilos.css"> 
</head>
<body>
    <script>
function toggleMenu() {
  document.getElementById("sidebar").classList.toggle("active");
}
</script>

    <!-- Botón menú hamburguesa -->
<div class="menu-toggle" onclick="toggleMenu()">
  &#9776;
</div>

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

    <div class="barra-productos">
    <h2>Productos</h2>
    <a href="novedades.php" class="btn-novedades">Novedades</a>
</div>

    <header>
        <h1>Trigo y Miel</h1> <!-- Nombre de la tienda -->
        <p>Tienda Saludable</p> <!-- Slogan -->
    </header>

    <div class="buscador">
        <!-- Barra de búsqueda -->
        <form method="GET"> <!-- Se usa GET para que aparezca en la URL -->
            <input type="text" name="buscar" placeholder="Buscar producto" 
                   value="<?php echo htmlspecialchars($busqueda); ?>"> <!-- Mantiene lo buscado -->
            <button type="submit">🔍</button> <!-- Botón de buscar -->
        </form>
    </div>

    <div class="productos">
        <!-- Recorre y muestra los productos filtrados -->
        <?php foreach ($filtrados as $p): ?>
            <div class="producto">
                <img src="<?php echo $p["imagen"]; ?>" alt="<?php echo $p["nombre"]; ?>"> 
                <h3><?php echo $p["nombre"]; ?></h3> 
                <p>$<?php echo number_format($p["precio"], 2); ?></p> 
            </div>
        <?php endforeach; ?>
    </div>
    <div style="text-align: right; padding: 10px;">
    <a href="logout.php" style="
        background-color: #c62828;
        color: white;
        padding: 8px 12px;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
    ">Cerrar sesión</a>
</div>

</body>
</html>
>