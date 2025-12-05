<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$basedatos = "trigo_y_miel4";

// Crear conexión (orientado a objetos)
$conn = new mysqli($servidor, $usuario, $password, $basedatos);

// Asignar también a $conexion para compatibilidad
$conexion = $conn;

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Establecer charset
$conn->set_charset("utf8");
?>
