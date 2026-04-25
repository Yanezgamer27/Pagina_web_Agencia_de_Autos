<?php
session_start();
session_unset();    // Limpia las variables de sesión
session_destroy();  // Destruye la sesión en el servidor

// Te redirige a la página principal en lugar de dejarte en el login
header("Location: index.php"); 
exit();
?>