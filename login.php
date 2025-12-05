<?php
session_start(); // Inicia la sesión (sirve para recordar si un usuario ya está logueado)
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> <!-- Configura los caracteres en español -->
    <title>Login - Trigo y Miel 4</title> <!-- Título que aparece en la pestaña del navegador -->
    <link rel="stylesheet" href="estilos.css"> <!-- Conecta con el archivo de estilos (diseño) -->
</head>
<body>
    <div class="container"> 
        <img src="imgagenes/logo.jpg" alt="Logo Trigo y Miel" class="logo"> <!-- Muestra el logo -->
        <h2>Iniciar Sesión</h2> <!-- Título de la página -->

        <!-- Formulario de login -->
        <form method="POST" action="validar.php"> 
            <!-- Cuando se envíe el formulario, los datos van al archivo "validar.php" -->
            
            <input type="text" name="usuario" placeholder="Usuario" required><br> 
            

            <input type="password" name="password" placeholder="Contraseña" required><br> 
            

            <button type="submit">Ingresar</button> 
            
        </form>
    </div>
</body>
</html>
