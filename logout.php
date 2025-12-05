<?php
session_start();   // Inicia la sesión
session_destroy(); // Borra todos los datos de la sesión
header("Location: login.php"); // Redirige al login
exit();
?>
