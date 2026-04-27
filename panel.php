<?php
session_start();
if (!isset($_SESSION['admin_logeado'])) { header("Location: login.php"); exit(); }
include 'conexion.php';
$resultado = $conexion->query("SELECT * FROM vehiculos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control | Obsidian</title>
    <link href="https://fonts.googleapis.com/css2?family=UnifrakturMaguntia&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #0f0f11; color: #fff; padding: 40px; }
        h1 { font-family: 'UnifrakturMaguntia', cursive; color: #f39c12; font-size: 3.5rem; text-align: center; }
        .container { max-width: 1000px; margin: 0 auto; }
        .header-panel { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 1px solid #333; padding-bottom: 20px; }
        .btn-add { background: #f39c12; color: #000; padding: 10px 20px; text-decoration: none; font-weight: bold; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; background: #1a1a1d; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #333; }
        th { background: #333; color: #f39c12; text-transform: uppercase; font-size: 0.8rem; }
        .btn-delete { color: #e74c3c; text-decoration: none; font-weight: bold; }
        .btn-logout { color: #888; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Panel Administrativo</h1>
        <div class="header-panel">
            <span>Bienvenido, Yanezgamer27</span>
            <div>
                <a href="agregar.php" class="btn-add">+ Agregar Auto</a>
                <a href="logout.php" class="btn-logout" style="margin-left: 20px;">Cerrar Sesión</a>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Vehículo</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $resultado->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><?php echo $row['marca'] . " " . $row['modelo']; ?></td>
                    <td>$<?php echo number_format($row['precio']); ?></td>
                    <td>
                        <a href="editar.php?id=<?php echo $row['id']; ?>" style="color: #3498db; text-decoration: none; margin-right: 15px;">Editar</a>
                        <a href="eliminar.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('¿Seguro que quieres eliminarlo?')">Eliminar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>