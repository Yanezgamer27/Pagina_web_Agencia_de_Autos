<?php
// DATOS PARA QUE FUNCIONE EN TU COMPU (XAMPP)
$host = "localhost"; 
$user = "root";
$pass = ""; 
$db   = "agencia_autos"; // Pon el nombre que usas en XAMPP

$conexion = new mysqli($host, $user, $pass, $db);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>