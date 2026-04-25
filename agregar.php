<?php
session_start();
if (!isset($_SESSION['admin_logeado'])) { header("Location: login.php"); exit(); }
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $precio = $_POST['precio'];
    
    // Subida de imagen
    $nombre_img = time() . "_" . $_FILES['foto']['name'];
    $ruta_destino = "img/" . $nombre_img;

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $ruta_destino)) {
        $sql = "INSERT INTO vehiculos (marca, modelo, precio, img_exterior) VALUES ('$marca', '$modelo', '$precio', '$ruta_destino')";
        if ($conexion->query($sql)) { header("Location: panel.php"); }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Auto | Obsidian</title>
    <link href="https://fonts.googleapis.com/css2?family=UnifrakturMaguntia&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #0f0f11; color: #fff; padding: 40px; }
        h1 { font-family: 'UnifrakturMaguntia', cursive; color: #f39c12; font-size: 3rem; text-align: center; }
        .form-card { background: #1a1a1d; padding: 30px; border-radius: 15px; max-width: 500px; margin: 0 auto; border: 1px solid #333; }
        input { width: 100%; padding: 12px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #333; background: #0f0f11; color: #fff; box-sizing: border-box; }
        label { display: block; margin-bottom: 10px; color: #888; }
        .btn-save { background: #f39c12; color: #000; border: none; padding: 15px; width: 100%; font-weight: bold; cursor: pointer; border-radius: 5px; flex: 1; }
        
        /* Estilos para el botón Exit / Cancelar */
        .btn-exit { 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            background: #333; 
            color: #fff; 
            border: 1px solid #444; 
            padding: 15px; 
            text-decoration: none; 
            font-weight: bold; 
            border-radius: 5px; 
            transition: 0.3s; 
            flex: 1; 
            text-align: center;
        }
        .btn-exit:hover { background: #e74c3c; border-color: #e74c3c; }
        .button-group { display: flex; gap: 10px; }
    </style>
</head>
<body>
    <h1>Nuevo Exótico</h1>
    <div class="form-card">
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="marca" placeholder="Marca" required>
            <input type="text" name="modelo" placeholder="Modelo" required>
            <input type="number" name="precio" placeholder="Precio MXN" required>
            <label>Foto del Vehículo:</label>
            <input type="file" name="foto" accept="image/*" required>
            
            <div class="button-group">
                <button type="submit" class="btn-save">Publicar en Inventario</button>
                <a href="panel.php" class="btn-exit">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>