<?php
session_start();
require 'config/db.php';

// 1. Seguridad
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'staff'])) {
    header('Location: login.php');
    exit;
}

$mensaje = '';
$error = '';

// 2. Lógica para GUARDAR (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion_corta = $_POST['descripcion_corta'];
    $descripcion_detallada = $_POST['descripcion_detallada'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $categoria_id = $_POST['categoria_id'];

    // Manejo de IMAGEN
    $imagen_nombre = null;

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
        $nombre_archivo = $_FILES['imagen']['name'];
        $ext = strtolower(pathinfo($nombre_archivo, PATHINFO_EXTENSION));

        // Validar extensión
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            // Generar nombre único para no sobrescribir fotos (ej: pastel_654a3d.jpg)
            $nuevo_nombre = uniqid('prod_') . '.' . $ext;
            $destino = 'uploads/' . $nuevo_nombre;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
                $imagen_nombre = $nuevo_nombre;
            } else {
                $error = "Error al subir la imagen a la carpeta.";
            }
        } else {
            $error = "Formato de imagen no válido. Solo JPG, PNG o WEBP.";
        }
    }

    if (empty($error)) {
        try {
            $sql = "INSERT INTO productos (nombre, descripcion_corta, descripcion_detallada, precio, stock, categoria_id, imagen_principal) 
                    VALUES (:nombre, :desc_corta, :desc_larga, :precio, :stock, :cat_id, :img)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':desc_corta' => $descripcion_corta,
                ':desc_larga' => $descripcion_detallada,
                ':precio' => $precio,
                ':stock' => $stock,
                ':cat_id' => $categoria_id,
                ':img' => $imagen_nombre
            ]);

            // Redirigir al listado con éxito
            header('Location: admin_productos.php?msg=creado');
            exit;
        } catch (PDOException $e) {
            $error = "Error en base de datos: " . $e->getMessage();
        }
    }
}

// 3. Lógica para MOSTRAR (GET): Traer categorías para el select
$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nuevo Producto - La Cocina</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* --- TUS ESTILOS GLOBALES (Igual que en admin_productos.php) --- */
        :root {
            --primary: #9e2a2b;
            --primary-dark: #540b0e;
            --accent: #e09f3e;
            --bg-light: #fff8f0;
            --text: #3e2723;
            --white: #ffffff;
            --gray: #f5f5f5;
            --border: #ddd;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--bg-light);
            display: flex;
            min-height: 100vh;
            color: var(--text);
        }

        /* Sidebar (Copia idéntica para mantener consistencia) */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 20px;
            position: fixed;
            height: 100%;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--accent);
        }

        .menu-item {
            display: block;
            padding: 15px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            margin-bottom: 5px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 40px;
            width: 100%;
        }

        /* Form Container */
        .form-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            max-width: 800px;
            margin: 0 auto;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            color: var(--primary);
            margin-bottom: 30px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 15px;
            font-family: 'Roboto', sans-serif;
            transition: 0.3s;
            background-color: #fafafa;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--accent);
            background-color: white;
            box-shadow: 0 0 0 3px rgba(224, 159, 62, 0.1);
        }

        textarea {
            resize: vertical;
            height: 100px;
        }

        /* File Input Personalizado */
        .file-input-wrapper {
            border: 2px dashed var(--border);
            padding: 30px;
            text-align: center;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            background: #fafafa;
        }

        .file-input-wrapper:hover {
            border-color: var(--accent);
            background: #fffbf0;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(158, 42, 43, 0.3);
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }


        /* Estilos para cuando hay imagen seleccionada */
        .file-input-wrapper.has-file {
            border-color: var(--success);
            /* O el color verde que definimos antes #386641 */
            background-color: #f0fdf4;
            border-style: solid;
        }

        .preview-image {
            max-width: 100%;
            max-height: 200px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 10px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .success-message {
            color: #386641;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            animation: popIn 0.3s ease-out;
        }

        @keyframes popIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="brand"><span>🧁</span> Pastelería</div>
        <nav>
            <a href="dashboard.php" class="menu-item">Inicio</a>
            <a href="admin_productos.php" class="menu-item" style="background: rgba(255,255,255,0.15); color: white;">📦 Mis Productos</a>
            <a href="logout.php" class="menu-item">🚪 Salir</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="form-card">
            <h1>Crear Nueva Delicia</h1>

            <?php if ($error): ?>
                <div class="alert"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="admin_crear_producto.php" method="POST" enctype="multipart/form-data">

                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Nombre del Producto</label>
                        <input type="text" name="nombre" placeholder="Ej: Torta Selva Negra" required>
                    </div>

                    <div class="form-group">
                        <label>Categoría</label>
                        <select name="categoria_id" required>
                            <option value="">-- Selecciona --</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>">
                                    <?php echo htmlspecialchars($cat['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Precio ($)</label>
                        <input type="number" name="precio" step="0.01" min="0" placeholder="0.00" required>
                    </div>

                    <div class="form-group full-width">
                        <label>Descripción Corta (Vista rápida)</label>
                        <input type="text" name="descripcion_corta" placeholder="Breve resumen para la tarjeta del producto" maxlength="255">
                    </div>

                    <div class="form-group full-width">
                        <label>Historia / Detalle (Descripción completa)</label>
                        <textarea name="descripcion_detallada" placeholder="Ingredientes, sensaciones, detalles exquisitos..."></textarea>
                    </div>

                    <div class="form-group">
                        <label>Stock Inicial</label>
                        <input type="number" name="stock" value="10" min="0" required>
                    </div>

                    <div class="form-group">
                        <label>Fotografía del Pastel</label>

                        <div class="file-input-wrapper" id="dropZone" onclick="document.getElementById('fileInput').click()">

                            <div id="initialContent">
                                <span style="font-size: 32px;">📸</span><br>
                                <span style="color: #888; font-size: 14px; font-weight: 500;">Toca para elegir una foto digna de Instagram</span>
                            </div>

                            <div id="previewContent" class="hidden" style="display: none;">
                                <img id="imgPreview" class="preview-image" src="" alt="Vista previa">
                                <div class="success-message">
                                    <span>✅</span> ¡Foto lista para el horno!
                                    <br><small style="color: #666; font-weight: normal;">(Clic para cambiarla)</small>
                                </div>
                            </div>

                            <input type="file" name="imagen" id="fileInput" accept="image/*" style="display: none;">
                        </div>
                    </div>

                </div>

                <button type="submit" class="btn-submit">Hornear Producto (Guardar)</button>
                <a href="admin_productos.php" style="display:block; text-align:center; margin-top:15px; color: #888; text-decoration:none;">Cancelar</a>
            </form>
        </div>
    </div>
    <script src="js/admin_crear_producto.js"></script>

</body>

</html>