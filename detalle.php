<?php
include 'conexion.php';

if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }
$id = $_GET['id'];

$resultado = $conexion->query("SELECT * FROM vehiculos WHERE id = $id");
if ($resultado->num_rows == 0) { echo "<h1>Vehículo no encontrado.</h1>"; exit(); }
$auto = $resultado->fetch_assoc();

$fotos_extra = $conexion->query("SELECT * FROM fotos_extra WHERE vehiculo_id = $id");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $auto['marca'] . " " . $auto['modelo']; ?> - Obsidian Exotics</title>
    
    <meta name="robots" content="noindex, nofollow">
    
    <meta name="description" content="Descubre el <?php echo $auto['marca'] . ' ' . $auto['modelo']; ?> en Obsidian Exotics.">
    <meta property="og:title" content="<?php echo $auto['marca'] . ' ' . $auto['modelo']; ?> - Obsidian Exotics">
    <meta property="og:description" content="Precio: $<?php echo number_format($auto['precio'], 2); ?> MXN. Especificaciones de alto rendimiento.">
    <meta property="og:image" content="<?php echo $auto['img_exterior']; ?>">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=UnifrakturMaguntia&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        body { font-family: 'Poppins', sans-serif; background-color: #0f0f11; color: #ffffff; margin: 0; padding: 0; padding-bottom: 80px; }
        
        .topbar { display: flex; justify-content: space-between; align-items: center; background-color: #1a1a1d; padding: 15px 40px; border-bottom: 1px solid #333; position: sticky; top: 0; z-index: 100; }
        .logo { font-family: 'UnifrakturMaguntia', cursive; font-size: 32px; color: #f39c12; margin: 0; text-decoration: none;}
        .back-btn { color: #aaa; text-decoration: none; font-size: 16px; transition: 0.3s; }
        .back-btn:hover { color: #fff; }

        .header-auto { text-align: center; padding: 50px 20px 20px; }
        .header-auto h1 { font-size: 3rem; margin: 0; font-weight: 600; color: #eee; }
        .header-auto h2 { color: #f39c12; font-size: 1.5rem; font-weight: 400; margin-top: 10px; }
        
        .galeria-detalle { max-width: 1200px; margin: 0 auto 60px; padding: 0 20px; }
        .foto-principal { width: 100%; height: auto; max-height: 700px; object-fit: cover; border-radius: 10px; margin-bottom: 20px; border: 1px solid #333; }
        
        .grid-fotos { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px; }
        .grid-fotos img { width: 100%; height: 180px; object-fit: cover; border-radius: 8px; border: 1px solid #333; cursor: pointer; transition: 0.3s; }
        .grid-fotos img:hover { filter: brightness(1.2); border-color: #f39c12; }

        .specs-container { background-color: #1a1a1d; padding: 60px 20px; border-top: 1px solid #333; }
        .specs-content { max-width: 1200px; margin: 0 auto; }
        .specs-title { font-size: 2.5rem; color: #eee; margin-bottom: 40px; border-bottom: 2px solid #f39c12; padding-bottom: 10px; display: inline-block; }
        
        .quick-stats { display: flex; flex-wrap: wrap; justify-content: space-between; margin-bottom: 50px; gap: 20px; }
        .stat-box { text-align: center; flex: 1; min-width: 150px; }
        .stat-box h3 { color: #f39c12; font-size: 2rem; margin: 0; }
        .stat-box p { color: #888; font-size: 0.9rem; margin-top: 5px; text-transform: uppercase; letter-spacing: 1px; }

        .specs-layout { display: flex; flex-wrap: wrap; gap: 50px; }
        .descripcion-texto { flex: 2; min-width: 300px; color: #ccc; font-size: 1.1rem; line-height: 1.8; }
        
        .lista-tecnica { flex: 1; min-width: 300px; background: #0f0f11; padding: 30px; border-radius: 10px; border: 1px solid #2a2a2a; }
        .lista-tecnica h4 { color: #fff; margin-top: 0; font-size: 1.2rem; border-bottom: 1px solid #333; padding-bottom: 10px; }
        .tech-item { margin-bottom: 15px; }
        .tech-label { color: #888; font-size: 0.8rem; text-transform: uppercase; display: block; }
        .tech-value { color: #eee; font-size: 1rem; font-weight: 600; }

        .sticky-footer { position: fixed; bottom: 0; width: 100%; background: rgba(26, 26, 29, 0.95); backdrop-filter: blur(10px); padding: 15px 0; border-top: 1px solid #f39c12; text-align: center; z-index: 1000; }
        .precio-final { font-size: 1.8rem; font-weight: bold; color: #2ecc71; margin-right: 30px; vertical-align: middle; }
        .btn-comprar { display: inline-block; background-color: #f39c12; color: #121212; padding: 15px 40px; font-weight: bold; text-decoration: none; border-radius: 5px; font-size: 1.1rem; transition: 0.3s; }
        .btn-comprar:hover { background-color: #e67e22; color: #fff; }

        /* MÓVIL */
        @media (max-width: 768px) {
            .topbar { padding: 15px 20px; flex-wrap: wrap; justify-content: center; gap: 10px;}
            .header-auto h1 { font-size: 2.2rem; }
            .grid-fotos { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); }
            .specs-layout { flex-direction: column; gap: 30px; }
            .sticky-footer { display: flex; flex-direction: column; gap: 10px; padding: 15px 20px; }
            .precio-final { margin-right: 0; font-size: 1.5rem; }
            .btn-comprar { padding: 12px; width: 100%; box-sizing: border-box; }
        }
    </style>
</head>
<body>

    <div class="topbar">
        <a href="index.php" class="back-btn">← Volver al Catálogo</a>
        <a href="index.php" class="logo">Obsidian Exotics</a>
    </div>

    <div class="header-auto">
        <h1><?php echo $auto['marca'] . " " . $auto['modelo']; ?></h1>
        <?php if(!empty($auto['anio'])) echo "<h2>Modelo " . $auto['anio'] . "</h2>"; ?>
    </div>

    <div class="galeria-detalle">
        <img src="<?php echo $auto['img_exterior']; ?>" class="foto-principal" id="fotoVisor">
        <div class="grid-fotos">
            <img src="<?php echo $auto['img_exterior']; ?>" onclick="cambiarFoto(this.src)" title="Vista Exterior">
            <img src="<?php echo $auto['img_interior']; ?>" onclick="cambiarFoto(this.src)" title="Vista Interior">
            <?php 
            if ($fotos_extra && $fotos_extra->num_rows > 0) {
                while($foto = $fotos_extra->fetch_assoc()) {
                    echo '<img src="'.$foto['ruta_foto'].'" onclick="cambiarFoto(this.src)">';
                }
            }
            ?>
        </div>
    </div>

    <div class="specs-container">
        <div class="specs-content">
            <h2 class="specs-title">Especificaciones Técnicas</h2>
            <div class="quick-stats">
                <div class="stat-box"><h3><?php echo !empty($auto['motor']) ? $auto['motor'] : "N/D"; ?></h3><p>Motor</p></div>
                <div class="stat-box"><h3><?php echo !empty($auto['velocidad_max']) ? $auto['velocidad_max'] : "N/D"; ?></h3><p>Velocidad Máx</p></div>
                <div class="stat-box"><h3><?php echo !empty($auto['aceleracion']) ? $auto['aceleracion'] : "N/D"; ?></h3><p>0 - 100 km/h</p></div>
                <div class="stat-box"><h3><?php echo !empty($auto['potencia']) ? $auto['potencia'] : "N/D"; ?></h3><p>Potencia</p></div>
            </div>

            <div class="specs-layout">
                <div class="descripcion-texto">
                    <?php echo !empty($auto['descripcion']) ? nl2br($auto['descripcion']) : "Especificaciones no disponibles."; ?>
                </div>
                <div class="lista-tecnica">
                    <h4>Configuración y Equipamiento</h4>
                    <div class="tech-item"><span class="tech-label">Kilometraje</span><span class="tech-value"><?php echo !empty($auto['kilometros']) ? number_format($auto['kilometros']) . " km" : "0 km"; ?></span></div>
                    <?php 
                    if(!empty($auto['especificaciones'])) {
                        echo "<div class='tech-item' style='margin-top: 20px;'><span class='tech-label'>Detalles Extra</span><span class='tech-value' style='font-size:0.9rem; font-weight:normal;'>".nl2br($auto['especificaciones'])."</span></div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <div class="sticky-footer">
        <span class="precio-final">$<?php echo number_format($auto['precio'], 2); ?> MXN</span>
        <?php $mensajeWA = urlencode("Hola, me interesa el " . $auto['marca'] . " " . $auto['modelo'] . "."); ?>
        <a href="https://wa.me/527228353292?text=<?php echo $mensajeWA; ?>" target="_blank" class="btn-comprar">
            Agendar Cita en Showroom
        </a>
    </div>

    <script>
        function cambiarFoto(nuevaRuta) { document.getElementById('fotoVisor').src = nuevaRuta; }
    </script>
</body>
</html>