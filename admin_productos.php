<?php
session_start();
require 'config/db.php';

// 1. Seguridad: Si no es admin o staff, ¡fuera de la cocina!
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'staff'])) {
    header('Location: login.php');
    exit;
}

// 2. Lógica: Traer los productos de la Base de Datos
try {
    // Hacemos un JOIN con categorías para mostrar el nombre de la categoría y no solo el número
    $sql = "SELECT p.*, c.nombre as categoria_nombre 
            FROM productos p 
            LEFT JOIN categorias c ON p.categoria_id = c.id 
            ORDER BY p.id DESC";
    $stmt = $pdo->query($sql);
    $productos = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error al cargar el menú: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario - La Cocina</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        /* --- ESTILOS GLOBALES (Red Velvet Theme) --- */
        :root {
            --primary: #9e2a2b;
            /* Vino / Red Velvet */
            --primary-dark: #540b0e;
            /* Chocolate oscuro */
            --accent: #e09f3e;
            /* Dorado */
            --bg-light: #fff8f0;
            /* Crema */
            --text: #3e2723;
            --white: #ffffff;
            --gray: #f5f5f5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--bg-light);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* --- SIDEBAR (Menú Lateral) --- */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            padding: 20px;
            position: fixed;
            height: 100%;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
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
            transition: all 0.3s;
            font-weight: 500;
        }

        .menu-item:hover,
        .menu-item.active {
            background: rgba(255, 255, 255, 0.15);
            color: var(--white);
            transform: translateX(5px);
            border-left: 4px solid var(--accent);
        }

        /* --- CONTENIDO PRINCIPAL --- */
        .main-content {
            margin-left: 260px;
            /* Ancho del sidebar */
            padding: 40px;
            width: 100%;
        }

        .header-page {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            color: var(--primary);
            font-size: 32px;
        }

        /* Botón Nuevo */
        .btn-add {
            background-color: var(--primary);
            color: white;
            padding: 12px 24px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(158, 42, 43, 0.3);
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-add:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* --- TABLA ELEGANTE --- */
        .table-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            /* Para bordes redondeados */
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: var(--primary);
            color: white;
            text-align: left;
            padding: 18px;
            font-weight: 500;
            font-family: 'Playfair Display', serif;
            letter-spacing: 1px;
        }

        td {
            padding: 15px 18px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background-color: #fffbf7;
        }

        /* Estilos para celdas especificas */
        .thumb-img {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid var(--accent);
        }

        .price-tag {
            font-weight: bold;
            color: var(--primary-dark);
        }

        .stock-badge {
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }

        .stock-ok {
            background-color: #e8f5e9;
            color: #2e7d32;
        }

        .stock-low {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        .stock-out {
            background-color: #ffebee;
            color: #c62828;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn-action {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            transition: 0.2s;
        }

        .edit {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .delete {
            background-color: #ffebee;
            color: #c62828;
        }

        .edit:hover {
            background-color: #bbdefb;
        }

        .delete:hover {
            background-color: #ffcdd2;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="brand">
            <a href="index.php" target="_blank" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 10px; width: 100%;">
                <span>🧁</span> Pastelería
            </a>
        </div>
        <nav>
            <a href="dashboard.php" class="menu-item">Inicio / Resumen</a>
            <a href="admin_productos.php" class="menu-item active">📦 Mis Productos</a>
            <a href="admin_pedidos.php" class="menu-item">📋 Pedidos</a>
            <a href="admin_clientes.php" class="menu-item">👥 Clientes</a>
            <a href="admin_testimonios.php" class="menu-item">🌟 Reseñas</a>
            <a href="#" class="menu-item" style="margin-top: 50px;">⚙️ Configuración</a>
            <a href="logout.php" class="menu-item">🚪 Cerrar Sesión</a>
        </nav>
    </div>

    <div class="main-content">

        <div class="header-page">
            <div>
                <h1>Inventario de Delicias</h1>
                <p style="color: #777;">Gestiona lo que verán tus clientes hoy.</p>
            </div>

            <?php if (isset($_GET['msg'])): ?>
                <div id="alertBox" style="
                    padding: 15px; 
                    border-radius: 10px; 
                    margin-bottom: 20px; 
                    font-weight: bold; 
                    text-align: center; 
                    transition: opacity 0.5s ease; /* Magia para suavizar */
                    opacity: 1;
                    ">
                    <?php
                    if ($_GET['msg'] == 'creado') echo '<div style="background:#e8f5e9; color:#2e7d32; border:1px solid #c8e6c9; padding: 10px; border-radius: 8px;">✨ ¡Nuevo pastel añadido al horno!</div>';
                    if ($_GET['msg'] == 'actualizado') echo '<div style="background:#e3f2fd; color:#1565c0; border:1px solid #bbdefb; padding: 10px; border-radius: 8px;">✏️ Receta actualizada correctamente.</div>';
                    if ($_GET['msg'] == 'borrado') echo '<div style="background:#ffebee; color:#c62828; border:1px solid #ffcdd2; padding: 10px; border-radius: 8px;">🗑️ Pastel eliminado del menú.</div>';
                    ?>
                </div>

                <script>
                    // Esperar 3 segundos (3000 ms)
                    setTimeout(() => {
                        const box = document.getElementById('alertBox');
                        if (box) {
                            // 1. Hacerlo transparente
                            box.style.opacity = '0';

                            // 2. Esperar a que termine la transición (0.5s) y borrarlo del HTML
                            setTimeout(() => {
                                box.remove();
                                // Limpiar la URL para que si recarga no vuelva a salir
                                window.history.replaceState(null, null, window.location.pathname);
                            }, 500);
                        }
                    }, 3000);
                </script>
            <?php endif; ?>

            <a href="admin_crear_producto.php" class="btn-add">
                <span>+</span> Nuevo Pastel
            </a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($productos) > 0): ?>
                        <?php foreach ($productos as $prod): ?>
                            <tr>
                                <td>
                                    <?php if ($prod['imagen_principal']): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($prod['imagen_principal']); ?>" class="thumb-img" alt="Foto">
                                    <?php else: ?>
                                        <div class="thumb-img" style="background:#eee; display:flex; align-items:center; justify-content:center;">🍰</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($prod['nombre']); ?></strong><br>
                                    <small style="color:#888;"><?php echo substr(htmlspecialchars($prod['descripcion_corta']), 0, 30); ?>...</small>
                                </td>
                                <td><?php echo htmlspecialchars($prod['categoria_nombre'] ?? 'Sin categoría'); ?></td>
                                <td class="price-tag">$<?php echo number_format($prod['precio'], 2); ?></td>
                                <td>
                                    <?php
                                    $stock = $prod['stock'];
                                    $class = 'stock-ok';
                                    if ($stock == 0) $class = 'stock-out';
                                    elseif ($stock < 5) $class = 'stock-low';
                                    ?>
                                    <span class="stock-badge <?php echo $class; ?>">
                                        <?php echo $stock; ?> uds.
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="admin_editar_producto.php?id=<?php echo $prod['id']; ?>" class="btn-action edit">Editar</a>
                                        <a href="admin_borrar_producto.php?id=<?php echo $prod['id']; ?>"
                                            class="btn-action delete"
                                            onclick="return confirm('¿Estás seguro de borrar este pastel?');">Borrar</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align:center; padding: 50px;">
                                <p style="font-size: 18px; color: #999;">El horno está vacío 😢</p>
                                <p>¡Agrega tu primer producto!</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>