<?php
include 'conexion.php';

// Verificamos si se envió algo en la búsqueda
$query = isset($_GET['query']) ? $_GET['query'] : '';

// Buscamos coincidencias en marca o modelo
$sql = "SELECT * FROM vehiculos WHERE marca LIKE '%$query%' OR modelo LIKE '%$query%'";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados de búsqueda | Obsidian Exotics</title>
    <link href="https://fonts.googleapis.com/css2?family=UnifrakturMaguntia&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #0f0f11; color: #fff; padding: 40px; margin: 0; }
        
        h1 { 
            font-family: 'UnifrakturMaguntia', cursive; 
            color: #f39c12; 
            font-size: 3.5rem; 
            text-align: center; 
            margin-bottom: 10px;
        }

        .search-info { text-align: center; color: #888; margin-bottom: 40px; letter-spacing: 2px; text-transform: uppercase; }

        .container { max-width: 1200px; margin: 0 auto; }

        .btn-back { 
            display: inline-block; 
            color: #f39c12; 
            text-decoration: none; 
            font-weight: bold; 
            margin-bottom: 30px;
            transition: 0.3s;
        }
        .btn-back:hover { color: #fff; }

        /* --- GRILLA DE RESULTADOS --- */
        .catalogo {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .auto-card {
            background: #1a1a1d;
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid #333;
            transition: transform 0.3s;
        }
        .auto-card:hover { transform: translateY(-5px); border-color: #f39c12; }

        .auto-card img { width: 100%; height: 200px; object-fit: cover; }
        
        .info { padding: 20px; }
        .info h3 { margin: 0; font-size: 1.4rem; }
        .precio { color: #f39c12; font-weight: bold; font-size: 1.2rem; margin: 10px 0; }

        .no-results { text-align: center; padding: 50px; color: #666; font-style: italic; }
    </style>
</head>
<body>

<div class="container">
    <h1>Obsidian Exotics</h1>
    <p class="search-info">Resultados para: "<?php echo htmlspecialchars($query); ?>"</p>
    
    <a href="index.php" class="btn-back">← Volver al Inventario Completo</a>

    <section class="catalogo">
        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while($row = $resultado->fetch_assoc()): ?>
            <div class="auto-card">
                <img src="<?php echo $row['img_exterior']; ?>" alt="Vehículo">
                <div class="info">
                    <h3><?php echo $row['marca'] . " " . $row['modelo']; ?></h3>
                    <p class="precio">$<?php echo number_format($row['precio']); ?> MXN</p>
                    <a href="detalle.php?id=<?php echo $row['id']; ?>" style="color: #f39c12; text-decoration: none; font-weight: bold;">Ver Detalles →</a>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-results">
                <p>No se encontraron vehículos que coincidan con tu búsqueda.</p>
            </div>
        <?php endif; ?>
    </section>
</div>

</body>
</html>