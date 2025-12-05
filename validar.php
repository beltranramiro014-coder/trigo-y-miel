<?php
session_start(); 
// Inicia la sesión (sirve para recordar al usuario cuando inicia sesión)

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "trigo_y_miel4"); 
-...se conecta con el localhost....

if ($conexion->connect_error) { 
    die("Error de conexión: " . $conexion->connect_error); 
    // Si la conexión falla, muestra el error 
}

// Recibe los datos que el usuario escribió en el formulario (login.php)
$usuario = $_POST['usuario'];   /
$password = $_POST['password']; 

// Busca en la base de datos si existe un usuario con esos datos
$sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND password = '$password'";
$resultado = $conexion->query($sql); 

// Si encontró al menos 1 fila, significa que el usuario existe
if ($resultado->num_rows > 0) { 
    $_SESSION['usuario'] = $usuario; // Guarda el usuario en la sesión
    header("Location: index.php");   // Redirige a la página principal (index.php)
    exit(); // Termina la ejecución del script
} else {
    // Si no encontró coincidencias, muestra mensaje de error
    echo "<div class='container'><p>❌ Usuario o contraseña incorrectos</p>";
    echo "<a href='login.php'>Volver</a></div>";
}

// Cierra la conexión con la base de datos
$conexion->close(); 
?>
