<?php
session_start(); // Inicia una sesión para guardar datos del usuario mientras navega

if ($_SERVER["REQUEST_METHOD"] == "POST") { // Verifica si el formulario fue enviado con método POST
    $usuario = $_POST["usuario"]; 
    $clave = $_POST["clave"];     

    if ($usuario === "admin" && $clave === "1234") { // Comprueba si el usuario es "admin" y la clave es "1234"
        $_SESSION["usuario"] = $usuario; // Guarda el nombre del usuario en la sesión
        header("Location: panel.php");//irige a la página productos.php
        exit(); // Termina el script para que no siga ejecutando más código
    } else {
        $error = "Usuario o contraseña incorrectos"; // Si no coincide, muestra un mensaje de error
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> <!-- Define el juego de caracteres, evita problemas con tildes -->
    <title>Login - Trigo y Miel</title> 
    <link rel="stylesheet" href="estilos.css"> <!-- Vincula la hoja de estilos CSS -->
</head>
<body>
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

    <div class="login-container"> <!-- Contenedor del formulario -->
        <h2>Iniciar Sesión</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?> <!-- Muestra el error si existe -->
        <form method="POST"> <!-- Formulario que envía los datos con método POST -->
            <input type="text" name="usuario" placeholder="Usuario" required> <!-- Campo para escribir el usuario -->
            <input type="password" name="clave" placeholder="Contraseña" required> <!-- Campo para la clave -->
            <div class="terminos">
  <label>
    <input type="checkbox" id="aceptar-terminos" name="aceptar_terminos" required>
    Acepto los 
    <a href="terminos.php" target="_blank" style="color: #1a73e8; text-decoration: underline;">
      Términos y Condiciones
    </a>
  </label>
</div>

            <button type="submit">Entrar</button> <!-- Botón para enviar el formulario -->
        </form>
    </div>
    <script>
document.addEventListener('DOMContentLoaded', function() {
  const form = document.querySelector('form');
  const checkbox = document.getElementById('aceptar-terminos');

  form.addEventListener('submit', function(e) {
    if (!checkbox.checked) {
      e.preventDefault();
      alert('Debes aceptar los Términos y Condiciones para continuar.');
    }
  });
});
</script>

</body>
</html>
