<?php
require 'config/db.php';

// 1. Validar que venga un ID en la URL (ej: producto.php?id=5)
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

// 2. Buscar el pastel en la Base de Datos
try {
    // Usamos prepare() para evitar inyecciones SQL (seguridad básica)
    $stmt = $pdo->prepare("SELECT p.*, c.nombre as categoria_nombre 
                           FROM productos p 
                           LEFT JOIN categorias c ON p.categoria_id = c.id 
                           WHERE p.id = :id AND p.activo = 1 LIMIT 1");
    $stmt->execute(['id' => $id]);
    $producto = $stmt->fetch();

    // Si el ID no existe o el producto fue borrado
    if (!$producto) {
        die("<h1>El pastel que buscas ya se terminó (o no existe) 😢</h1><a href='index.php'>Volver al menú</a>");
    }

} catch (PDOException $e) {
    die("Error de conexión");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($producto['nombre']); ?> | Pastelería Exquisita</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- TUS ESTILOS BASE (Mismos de index.php) --- */
        :root {
            --primary: #9e2a2b;
            --primary-dark: #540b0e;
            --accent: #e09f3e;
            --bg-cream: #fff8f0;
            --text: #3e2723;
            --white: #ffffff;
            --whatsapp: #25D366; /* Color oficial de WhatsApp */
        }

        html { scroll-behavior: smooth; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--bg-cream);
            color: var(--text);
            line-height: 1.6;
        }

        /* Navbar Minimalista (Para volver) */
        .navbar-simple {
            padding: 20px 5%;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .logo { font-family: 'Playfair Display', serif; font-weight: bold; color: var(--primary); text-decoration: none; font-size: 1.2rem; }
        .back-link { text-decoration: none; color: #666; display: flex; align-items: center; gap: 5px; font-weight: 600; transition: 0.3s; }
        .back-link:hover { color: var(--primary); transform: translateX(-5px); }

        /* --- DETALLE DEL PRODUCTO --- */
        .product-container {
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 1fr; /* Mitad foto, mitad texto */
            gap: 60px;
            align-items: start;
        }

        /* Columna Izquierda: FOTO */
        .product-image-wrapper {
            background: white;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.05);
            position: relative;
        }
        
        .product-img {
            width: 100%;
            height: auto;
            border-radius: 15px;
            object-fit: cover;
            aspect-ratio: 1/1; /* Cuadrada */
        }

        /* Columna Derecha: INFO */
        .product-info { padding-top: 20px; }

        .cat-badge {
            display: inline-block;
            background: #ffebee;
            color: var(--primary);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: var(--primary-dark);
            margin-bottom: 10px;
            line-height: 1.1;
        }

        .price {
            font-size: 2rem;
            color: var(--accent);
            font-weight: bold;
            margin-bottom: 25px;
            display: block;
        }

        .short-desc {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 30px;
            font-weight: 300;
        }

        .divider { height: 1px; background: #e0e0e0; margin: 30px 0; }

        .long-desc h3 { font-family: 'Playfair Display', serif; margin-bottom: 10px; color: var(--primary); }
        .long-desc p { color: #666; margin-bottom: 15px; font-size: 0.95rem; }

        /* Controles de Compra */
        .purchase-controls {
            margin-top: 30px;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.03);
            border: 1px solid #eee;
        }

        .stock-status {
            display: block;
            margin-bottom: 15px;
            font-size: 0.9rem;
            color: #2e7d32; /* Verde */
        }
        .stock-status.low { color: #ef6c00; }

        .btn-whatsapp {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background-color: var(--whatsapp);
            color: white;
            text-decoration: none;
            padding: 15px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
        }

        .btn-whatsapp:hover {
            background-color: #1ebd59;
            transform: translateY(-3px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .product-container { grid-template-columns: 1fr; gap: 30px; margin-top: 20px; }
            h1 { font-size: 2.2rem; }
        }
    </style>
</head>
<body>

    <nav class="navbar-simple">
        <a href="index.php" class="back-link">&larr; Volver al Menú</a>
        <a href="index.php" class="logo">🧁 Exquisita</a>
    </nav>

    <div class="product-container">
        
        <div class="product-image-wrapper">
            <img src="uploads/<?php echo htmlspecialchars($producto['imagen_principal']); ?>" 
                 alt="<?php echo htmlspecialchars($producto['nombre']); ?>" 
                 class="product-img"
                 onerror="this.src='https://via.placeholder.com/500x500?text=Foto+No+Disponible'">
        </div>

        <div class="product-info">
            
            <span class="cat-badge">
                <?php echo htmlspecialchars($producto['categoria_nombre'] ?? 'Postre'); ?>
            </span>

            <h1><?php echo htmlspecialchars($producto['nombre']); ?></h1>
            
            <span class="price">$<?php echo number_format($producto['precio'], 2); ?></span>

            <p class="short-desc">
                <?php echo htmlspecialchars($producto['descripcion_corta']); ?>
            </p>
            <!-- puchase-controls -->
             <div class="purchase-controls">
                <?php if($producto['stock'] > 0): ?>
                    
                    <form action="checkout.php" method="GET">
                        <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
                        
                        <div style="margin-bottom: 15px;">
                            <span class="stock-status">✅ Disponible (<?php echo $producto['stock']; ?> uds.)</span>
                        </div>

                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
                            <label style="font-weight: bold;">Cantidad:</label>
                            <select name="cantidad" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                                <?php 
                                // Limitamos la compra al stock disponible (máximo 10 para no locuras)
                                $max = min($producto['stock'], 10);
                                for($i=1; $i<=$max; $i++): ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <button type="submit" class="btn-whatsapp" style="background: var(--primary); border: none; cursor: pointer; width: 100%;">
                            Hacer Pedido en Web
                        </button>
                    </form>

                <?php else: ?>
                    <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 10px; text-align: center;">
                        <strong>🚫 Agotado por hoy</strong><br>
                        Este producto voló de la vitrina.
                    </div>
                <?php endif; ?>
            </div>

            <div class="divider"></div>

            <div class="long-desc">
                <h3>Detalles Exquisitos</h3>
                <p><?php echo nl2br(htmlspecialchars($producto['descripcion_detallada'])); ?></p>
            </div>

        </div>
    </div>

</body>
</html>