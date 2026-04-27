<?php
include 'conexion.php';

// Consulta para obtener los autos de la base de datos
$sql = "SELECT * FROM vehiculos";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Obsidian Exotics | Agencia de Autos Premium</title>
    
    <link href="https://fonts.googleapis.com/css2?family=UnifrakturMaguntia&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        /* --- ESTILOS BASE --- */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0f0f11;
            color: #fff;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* --- NAVBAR Y BUSCADOR --- */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background: #1a1a1d;
            border-bottom: 1px solid #333;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .menu-icon {
            cursor: pointer;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .menu-icon span {
            width: 25px;
            height: 3px;
            background: #f39c12;
            border-radius: 2px;
        }

        .search-container form {
            display: flex;
            background: #0f0f11;
            border-radius: 20px;
            padding: 5px 15px;
            border: 1px solid #444;
        }

        .search-container input {
            background: none;
            border: none;
            color: #fff;
            outline: none;
            padding: 5px;
            width: 150px;
        }

        .search-container button {
            background: none;
            border: none;
            cursor: pointer;
            color: #f39c12;
        }

        /* --- MENÚ LATERAL --- */
        .side-menu {
            position: fixed;
            top: 0;
            left: -250px;
            width: 250px;
            height: 100%;
            background: #1a1a1d;
            transition: 0.3s;
            z-index: 2000;
            padding-top: 60px;
            box-shadow: 5px 0 15px rgba(0,0,0,0.5);
        }

        .side-menu.active { left: 0; }

        .side-menu a {
            display: block;
            padding: 15px 25px;
            color: #fff;
            text-decoration: none;
            border-bottom: 1px solid #333;
        }

        /* --- HEADER Y TÍTULO GÓTICO --- */
        header {
            background: linear-gradient(to bottom, #1a1a1d, #0f0f11);
            padding: 100px 20px;
            text-align: center;
            border-bottom: 2px solid #f39c12;
        }

        h1 { 
            font-family: 'UnifrakturMaguntia', cursive;
            color: #f39c12; 
            margin: 0; 
            letter-spacing: 2px;
            font-size: 5rem; 
            font-weight: 400;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.8);
        }

        header p {
            color: #888;
            font-size: 1rem;
            letter-spacing: 4px;
            margin-top: 10px;
            text-transform: uppercase;
        }

        /* --- CATÁLOGO --- */
        .catalogo {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .auto-card {
            background: #1a1a1d;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s;
            border: 1px solid #333;
        }

        .auto-card:hover { transform: translateY(-10px); border-color: #f39c12; }
        .auto-card img { width: 100%; height: 220px; object-fit: cover; }
        .info { padding: 20px; }
        .precio { color: #f39c12; font-weight: bold; font-size: 1.2rem; }

        /* --- CONTACTO Y MAPA --- */
        .contacto-container {
            background: #1a1a1d;
            padding: 60px 20px;
            border-top: 2px solid #333;
        }

        .contacto-content {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            justify-content: center;
        }

        .info-texto { 
            flex: 1; 
            min-width: 300px; 
            display: flex; 
            flex-direction: column; 
            align-items: flex-start; 
        }

        .info-texto h2 { 
            font-family: 'UnifrakturMaguntia', cursive; 
            color: #f39c12; 
            font-size: 2.5rem; 
            margin-top: 0; 
        }

        .mapa-box { flex: 1.2; min-width: 300px; width: 100%; }

        iframe {
            width: 100%;
            height: 350px;
            border: 0;
            border-radius: 15px;
            filter: grayscale(100%) invert(92%) contrast(83%);
        }

        .btn-whatsapp {
            display: inline-block;
            background: #25d366;
            color: #000;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
            transition: 0.3s;
        }

        /* --- ESTILO NUEVO INSTAGRAM --- */
        .btn-instagram {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
            color: #fff;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 15px;
            transition: 0.3s;
        }

        .btn-instagram:hover { transform: scale(1.05); box-shadow: 0 5px 15px rgba(220, 39, 67, 0.4); }

        /* --- AJUSTES MÓVILES --- */
        @media (max-width: 768px) {
            .contacto-content { flex-direction: column; text-align: center; }
            .info-texto { align-items: center; }
            h1 { font-size: 3.5rem; }
            header { padding: 60px 15px; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="menu-icon" onclick="toggleMenu()">
        <span></span><span></span><span></span>
    </div>
    <div class="search-container">
        <form action="buscar.php" method="GET">
            <input type="text" name="query" placeholder="Buscar auto...">
            <button type="submit">🔍</button>
        </form>
    </div>
</nav>

<div class="side-menu" id="sideMenu">
    <a href="index.php">Inicio</a>
    <a href="login.php">Panel Administrador</a>
    <a href="#contacto">Contacto</a>
</div>

<header>
    <h1>Obsidian Exotics</h1>
    <p>Exclusividad en cada kilómetro</p>
</header>

<section class="catalogo">
    <?php while($row = $resultado->fetch_assoc()): ?>
    <div class="auto-card">
        <img src="<?php echo $row['img_exterior']; ?>" alt="Auto">
        <div class="info">
            <h3><?php echo $row['marca'] . " " . $row['modelo']; ?></h3>
            <p class="precio">$<?php echo number_format($row['precio']); ?> MXN</p>
            <a href="detalle.php?id=<?php echo $row['id']; ?>" style="color: #f39c12; text-decoration: none; font-weight: bold;">Ver Detalles →</a>
        </div>
    </div>
    <?php endwhile; ?>
</section>

<section id="contacto" class="contacto-container">
    <div class="contacto-content">
        <div class="info-texto">
            <h2>Showroom Santa Fe</h2>
            <p>📍 Av. Vasco de Quiroga 3800, Santa Fe, CDMX</p>
            <p>📞 Ventas: 52 7228353292</p>
            
            <a href="https://wa.me/527228353292" class="btn-whatsapp">Contactar por WhatsApp</a>
            
            <a href="https://www.instagram.com/luisyanez26?igsh=MW5uNTE2aTdja2xiMw==" target="_blank" class="btn-instagram">
                <img src="https://cdn-icons-png.flaticon.com/512/174/174855.png" alt="Instagram" style="width: 20px; vertical-align: middle; margin-right: 10px;">
                Síguenos en Instagram
            </a>
        </div>

        <div class="mapa-box">
            <iframe 
                width="100%" 
                height="350" 
                style="border:0; border-radius: 15px; filter: grayscale(100%) invert(92%) contrast(83%);" 
                loading="lazy" 
                allowfullscreen 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3763.9532549242985!2d-99.26190802410884!3d19.371199342618836!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d200df3f0014e7%3A0x6d1136b36873550!2sAv.%20Vasco+de+Quiroga+3800%2C+Santa+Fe%2C+Contadero%2C+Cuajimalpa+de+Morelos%2C+05109+Ciudad+de+M%C3%A9xico%2C+CDMX!5e0!3m2!1ses-419!2smx!4v1713998000000!5m2!1ses-419!2smx">
            </iframe>
        </div>
    </div>
</section>

<script>
    function toggleMenu() { document.getElementById("sideMenu").classList.toggle("active"); }
    
    window.onclick = function(event) {
        var menu = document.getElementById("sideMenu");
        if (!event.target.closest('.menu-icon') && !event.target.closest('.side-menu')) {
            menu.classList.remove("active");
        }
    }
</script>

</body>
</html>