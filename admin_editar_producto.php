<?php
session_start();
require 'config/db.php';

// 1. Seguridad
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'staff'])) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: admin_productos.php'); exit; }

$mensaje = '';
$error = '';

// 2. BUSCAR DATOS ACTUALES DEL PRODUCTO
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
$stmt->execute(['id' => $id]);
$producto = $stmt->fetch();

if (!$producto) { die("Producto no encontrado"); }

// 3. PROCESAR EL FORMULARIO (UPDATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $desc_corta = $_POST['descripcion_corta'];
    $desc_larga = $_POST['descripcion_detallada'];
    $cat_id = $_POST['categoria_id'];
    
    // Lógica de Imagen
    $imagen_final = $producto['imagen_principal']; // Por defecto, mantenemos la vieja

    // ¿Subieron una NUEVA imagen?
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            // 1. Subir la nueva
            $nuevo_nombre = uniqid('prod_') . '.' . $ext;
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], 'uploads/' . $nuevo_nombre)) {
                $imagen_final = $nuevo_nombre;

                // 2. Borrar la vieja del servidor (Limpieza)
                $ruta_vieja = 'uploads/' . $producto['imagen_principal'];
                if (file_exists($ruta_vieja) && !empty($producto['imagen_principal'])) {
                    unlink($ruta_vieja);
                }
            }
        } else {
            $error = "Formato de imagen no válido.";
        }
    }

    if (empty($error)) {
        try {
            $sql = "UPDATE productos SET 
                    nombre = :nom, 
                    descripcion_corta = :dc, 
                    descripcion_detallada = :dl, 
                    precio = :prec, 
                    stock = :stock, 
                    categoria_id = :cat, 
                    imagen_principal = :img 
                    WHERE id = :id";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nom' => $nombre,
                ':dc' => $desc_corta,
                ':dl' => $desc_larga,
                ':prec' => $precio,
                ':stock' => $stock,
                ':cat' => $cat_id,
                ':img' => $imagen_final,
                ':id' => $id
            ]);

            header('Location: admin_productos.php?msg=actualizado');
            exit;
        } catch (PDOException $e) {
            $error = "Error DB: " . $e->getMessage();
        }
    }
}

// Traer categorías para el Select
$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto | La Cocina</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* MISMOS ESTILOS DEL ADMIN (Para consistencia) */
        :root { --primary: #9e2a2b; --primary-dark: #540b0e; --accent: #e09f3e; --bg-light: #fff8f0; --text: #3e2723; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; background-color: var(--bg-light); color: var(--text); display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { width: 260px; background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; padding: 20px; position: fixed; height: 100%; }
        .brand { font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; margin-bottom: 40px; color: var(--accent); }
        .menu-item { display: block; padding: 15px; color: rgba(255,255,255,0.8); text-decoration: none; margin-bottom: 5px; border-radius: 10px; }
        .menu-item:hover { background: rgba(255,255,255,0.15); }

        .main-content { margin-left: 260px; padding: 40px; width: 100%; }

        /* Formulario */
        .form-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); max-width: 800px; margin: 0 auto; }
        h1 { font-family: 'Playfair Display', serif; color: var(--primary); margin-bottom: 30px; }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 20px; }
        .full-width { grid-column: span 2; }
        
        label { display: block; margin-bottom: 8px; font-weight: bold; font-size: 0.9rem; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px; background: #fafafa; }
        input:focus, textarea:focus { outline: none; border-color: var(--accent); background: white; }
        textarea { resize: vertical; height: 100px; }

        .btn-submit { background: var(--primary); color: white; border: none; padding: 15px; border-radius: 10px; font-size: 16px; font-weight: bold; cursor: pointer; width: 100%; margin-top: 10px; }
        .btn-submit:hover { background: var(--primary-dark); }
        
        /* Preview de Imagen Actual */
        .current-img-box { text-align: center; margin-bottom: 10px; padding: 10px; background: #eee; border-radius: 8px; }
        .current-img { max-height: 150px; border-radius: 8px; border: 2px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand"><span>🧁</span> Pastelería</div>
        <nav>
            <a href="admin_productos.php" class="menu-item">&larr; Volver</a>
            <a href="dashboard.php" class="menu-item">Inicio</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="form-card">
            <h1>Editar: <?php echo htmlspecialchars($producto['nombre']); ?></h1>

            <?php if($error): ?><div style="color:red; margin-bottom:15px;"><?php echo $error; ?></div><?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Nombre del Producto</label>
                        <input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Categoría</label>
                        <select name="categoria_id">
                            <?php foreach($categorias as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" 
                                    <?php echo ($cat['id'] == $producto['categoria_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Precio ($)</label>
                        <input type="number" name="precio" step="0.01" value="<?php echo $producto['precio']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" name="stock" value="<?php echo $producto['stock']; ?>" required>
                    </div>

                    <div class="form-group full-width">
                        <label>Descripción Corta</label>
                        <input type="text" name="descripcion_corta" value="<?php echo htmlspecialchars($producto['descripcion_corta']); ?>">
                    </div>

                    <div class="form-group full-width">
                        <label>Descripción Detallada</label>
                        <textarea name="descripcion_detallada"><?php echo htmlspecialchars($producto['descripcion_detallada']); ?></textarea>
                    </div>

                    <div class="form-group full-width">
                        <label>Imagen del Producto</label>
                        
                        <div class="current-img-box">
                            <p style="font-size: 0.8rem; color: #666; margin-bottom: 5px;">Imagen Actual:</p>
                            <img src="uploads/<?php echo $producto['imagen_principal']; ?>" class="current-img" onerror="this.style.display='none'">
                        </div>

                        <label style="font-size: 0.8rem; color: #888;">Subir nueva (Dejar vacío para mantener la actual):</label>
                        <input type="file" name="imagen" accept="image/*">
                    </div>
                </div>

                <button type="submit" class="btn-submit">Guardar Cambios</button>
            </form>
        </div>
    </div>

</body>
</html>