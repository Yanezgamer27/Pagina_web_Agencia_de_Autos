<?php
session_start();

// Configuración de acceso actualizada
$usuario_correcto = "Yanezgamer27";
$password_hash = '$2y$10$0P/9bqmxwXjQprtkbcGeKOwsTI3rMSJc8j3kN0RVmt6Wh5ElMDRza'; // Hash para LYR270106*

if (isset($_POST['login'])) {
    $usuario_ingresado = $_POST['usuario'];
    $password_ingresada = $_POST['password'];

    // Validación con el nuevo usuario y la contraseña cifrada
    if ($usuario_ingresado === $usuario_correcto && password_verify($password_ingresada, $password_hash)) {
        $_SESSION['admin_logeado'] = true;
        $_SESSION['nombre_usuario'] = "Yanezgamer27"; // Guardamos tu nombre para el saludo
        header("Location: panel.php");
        exit();
    } else {
        $error = "Acceso denegado";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login | Obsidian Exotics</title>
    <link href="https://fonts.googleapis.com/css2?family=UnifrakturMaguntia&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #0f0f11; color: #fff; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: #1a1a1d; padding: 40px; border-radius: 15px; border: 1px solid #f39c12; text-align: center; width: 100%; max-width: 400px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h1 { font-family: 'UnifrakturMaguntia', cursive; color: #f39c12; font-size: 3rem; margin-bottom: 30px; }
        input { width: 100%; padding: 12px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #333; background: #0f0f11; color: #fff; box-sizing: border-box; }
        button { background: #f39c12; color: #000; border: none; padding: 15px; width: 100%; font-weight: bold; cursor: pointer; border-radius: 5px; transition: 0.3s; }
        button:hover { background: #d68910; transform: scale(1.02); }
        a { color: #888; text-decoration: none; font-size: 0.9rem; display: block; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="login-card">
        <h1>Obsidian Exotics</h1>
        <?php if(isset($error)) echo "<p style='color: #e74c3c; font-weight: bold;'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit" name="login">Entrar al Sistema</button>
        </form>
        <a href="index.php">← Volver a la agencia</a>
    </div>
</body>
</html>