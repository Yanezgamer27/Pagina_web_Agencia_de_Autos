<?php
session_start();
if (!isset($_SESSION['admin_logeado'])) { header("Location: login.php"); exit(); }
include 'conexion.php';

$id = $_GET['id'];

// --- NUEVA LÓGICA PARA ELIMINAR FOTO EXTRA ---
if (isset($_GET['eliminar_foto'])) {
    $id_foto = $_GET['eliminar_foto'];
    
    // Buscamos la ruta de la foto para borrar el archivo físico
    $foto_res = $conexion->query("SELECT ruta_foto FROM fotos_extra WHERE id = $id_foto");
    if ($foto_res->num_rows > 0) {
        $foto_data = $foto_res->fetch_assoc();
        if (file_exists($foto_data['ruta_foto'])) {
            unlink($foto_data['ruta_foto']); // Borra la imagen del servidor
        }
        // Borra el registro de la base de datos
        $conexion->query("DELETE FROM fotos_extra WHERE id = $id_foto");
    }
    header("Location: editar.php?id=$id"); // Recarga para ver los cambios
    exit();
}
// --------------------------------------------

$auto = $conexion->query("SELECT * FROM vehiculos WHERE id = $id")->fetch_assoc();
$fotos_extra = $conexion->query("SELECT * FROM fotos_extra WHERE vehiculo_id = $id");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_auto = $_POST['id']; $marca = $_POST['marca']; $modelo = $_POST['modelo'];
    $precio = $_POST['precio']; $descripcion = $_POST['descripcion'];
    $ruta_ext = $_POST['img_ext_actual']; $ruta_int = $_POST['img_int_actual'];
    
    $motor = $_POST['motor']; $velocidad_max = $_POST['velocidad_max'];
    $aceleracion = $_POST['aceleracion']; $potencia = $_POST['potencia'];
    $kilometros = $_POST['kilometros']; $especificaciones = $_POST['especificaciones'];

    if (!empty($_FILES['img_exterior']['name'])) {
        $ruta_ext = "img/" . basename($_FILES['img_exterior']['name']);
        move_uploaded_file($_FILES['img_exterior']['tmp_name'], $ruta_ext);
    }
    if (!empty($_FILES['img_interior']['name'])) {
        $ruta_int = "img/" . basename($_FILES['img_interior']['name']);
        move_uploaded_file($_FILES['img_interior']['tmp_name'], $ruta_int);
    }

    if(isset($_FILES['fotos_extra']['name'][0]) && $_FILES['fotos_extra']['name'][0] != "") {
        $total_archivos = count($_FILES['fotos_extra']['name']);
        $limite = min($total_archivos, 15);
        for($i = 0; $i < $limite; $i++) {
            $tmp_name = $_FILES['fotos_extra']['tmp_name'][$i];
            $name = basename($_FILES['fotos_extra']['name'][$i]);
            $ruta_nueva = "img/" . time() . "_" . $name;
            if(move_uploaded_file($tmp_name, $ruta_nueva)) {
                $conexion->query("INSERT INTO fotos_extra (vehiculo_id, ruta_foto) VALUES ($id_auto, '$ruta_nueva')");
            }
        }
    }

    $sql = "UPDATE vehiculos SET marca='$marca', modelo='$modelo', precio='$precio', descripcion='$descripcion', 
            img_exterior='$ruta_ext', img_interior='$ruta_int', motor='$motor', velocidad_max='$velocidad_max', 
            aceleracion='$aceleracion', potencia='$potencia', kilometros='$kilometros', especificaciones='$especificaciones' 
            WHERE id=$id_auto";
    
    $conexion->query($sql);
    header("Location: panel.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar - Obsidian Exotics</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=UnifrakturMaguntia&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
        body { font-family: 'Poppins', sans-serif; background-color: #0f0f11; color: #eee; padding: 40px; }
        .edit-card { background: #1a1a1d; padding: 40px; border-radius: 12px; max-width: 800px; margin: auto; border: 1px solid #333; }
        h2 { font-family: 'UnifrakturMaguntia', cursive; color: #f39c12; font-size: 38px; text-align: center; margin-bottom: 30px; }
        input, textarea { width: 100%; padding: 12px; margin-top: 8px; background: #0f0f11; border: 1px solid #333; border-radius: 6px; color: #fff; box-sizing: border-box; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .seccion-titulo { border-bottom: 1px solid #f39c12; color: #f39c12; padding-bottom: 5px; margin-top: 30px; margin-bottom: 15px; font-size: 1.2rem; }
        .preview-group { display: flex; gap: 20px; margin-top: 10px; background: #111; padding: 15px; border-radius: 8px; align-items: center; }
        .preview-group img { width: 80px; height: 50px; object-fit: cover; border-radius: 4px; }
        label { color: #888; font-size: 12px; }
        button { width: 100%; padding: 15px; background: #3498db; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; margin-top: 25px; transition: 0.3s; }
        button:hover { background: #2980b9; transform: scale(1.02); }
        .back { display: block; text-align: center; margin-top: 20px; color: #666; text-decoration: none; }
        .galeria-actual { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; }
        
        /* ESTILOS NUEVOS PARA EL BOTÓN DE ELIMINAR */
        .foto-container { position: relative; width: 60px; height: 60px; }
        .foto-container img { width: 100%; height: 100%; object-fit: cover; border-radius: 5px; border: 1px solid #444; }
        .btn-delete-foto { position: absolute; top: -5px; right: -5px; background: #e74c3c; color: white; border-radius: 50%; width: 18px; height: 18px; text-decoration: none; font-size: 12px; line-height: 18px; text-align: center; font-weight: bold; }
    </style>
</head>
<body>
    <div class="edit-card">
        <h2>Modificar Vehículo</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $auto['id']; ?>">
            <input type="hidden" name="img_ext_actual" value="<?php echo $auto['img_exterior']; ?>">
            <input type="hidden" name="img_int_actual" value="<?php echo $auto['img_interior']; ?>">

            <div class="seccion-titulo">Datos Generales</div>
            <div class="grid-2">
                <div><label>Marca</label><input type="text" name="marca" value="<?php echo $auto['marca']; ?>" required></div>
                <div><label>Modelo</label><input type="text" name="modelo" value="<?php echo $auto['modelo']; ?>" required></div>
                <div><label>Precio (MXN)</label><input type="number" step="0.01" name="precio" value="<?php echo $auto['precio']; ?>" required></div>
                <div><label>Kilometraje</label><input type="number" name="kilometros" value="<?php echo $auto['kilometros']; ?>" placeholder="Ej: 9802"></div>
            </div>
            <label>Descripción Principal</label>
            <textarea name="descripcion" rows="3"><?php echo $auto['descripcion']; ?></textarea>

            <div class="seccion-titulo">Ficha Técnica</div>
            <div class="grid-2">
                <div><label>Motor</label><input type="text" name="motor" value="<?php echo $auto['motor']; ?>" placeholder="Ej: V10 N/A 5.2 Lts"></div>
                <div><label>Velocidad Máxima</label><input type="text" name="velocidad_max" value="<?php echo $auto['velocidad_max']; ?>" placeholder="Ej: 335.0 km/h"></div>
                <div><label>Aceleración 0-100</label><input type="text" name="aceleracion" value="<?php echo $auto['aceleracion']; ?>" placeholder="Ej: 3.3 segs"></div>
                <div><label>Potencia</label><input type="text" name="potencia" value="<?php echo $auto['potencia']; ?>" placeholder="Ej: 610 HP"></div>
            </div>
            <label>Configuración y Equipamiento (Detalles extra)</label>
            <textarea name="especificaciones" rows="4" placeholder="Color exterior, rines, paquetes especiales..."><?php echo $auto['especificaciones']; ?></textarea>

            <div class="seccion-titulo">Fotografías Principales</div>
            <div class="preview-group">
                <img src="<?php echo $auto['img_exterior']; ?>">
                <div style="flex:1;"><label>Cambiar Exterior:</label><input type="file" name="img_exterior"></div>
            </div>
            <div class="preview-group">
                <img src="<?php echo $auto['img_interior']; ?>">
                <div style="flex:1;"><label>Cambiar Interior:</label><input type="file" name="img_interior"></div>
            </div>

            <div class="seccion-titulo">Galería de Fotos Adicionales</div>
            <?php if($fotos_extra->num_rows > 0): ?>
                <label>Fotos extra actuales (Haz clic en la X para quitar):</label>
                <div class="galeria-actual">
                    <?php while($f = $fotos_extra->fetch_assoc()): ?>
                        <div class="foto-container">
                            <img src="<?php echo $f['ruta_foto']; ?>">
                            <a href="editar.php?id=<?php echo $id; ?>&eliminar_foto=<?php echo $f['id']; ?>" 
                               class="btn-delete-foto" 
                               onclick="return confirm('¿Quitar esta foto de la galería?')">×</a>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
            <br>
            <label>Agregar más fotos (Puedes seleccionar varias a la vez, máximo 15):</label>
            <input type="file" name="fotos_extra[]" multiple accept="image/*" style="background:#111; padding: 15px;">

            <button type="submit">Actualizar Obsidian Database</button>
        </form>
        <a href="panel.php" class="back">← Cancelar Cambios</a>
    </div>
</body>
</html>