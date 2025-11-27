<?php
session_start();
require 'config/db.php';

// 1. Obtener Categorías para los filtros
try {
    $stmt_cat = $pdo->query("SELECT * FROM categorias ORDER BY nombre ASC");
    $categorias = $stmt_cat->fetchAll();
} catch (PDOException $e) {
    $categorias = [];
}

// 2. Obtener Productos (Filtrados o Todos)
$cat_id = isset($_GET['categoria']) ? $_GET['categoria'] : null;

try {
    if ($cat_id) {
        // Si eligió una categoría específica
        $stmt = $pdo->prepare("SELECT * FROM productos WHERE categoria_id = :cid AND activo = 1 ORDER BY stock DESC, nombre ASC");
        $stmt->execute(['cid' => $cat_id]);
    } else {
        // Si quiere ver TODO (Por defecto)
        $stmt = $pdo->query("SELECT * FROM productos WHERE activo = 1 ORDER BY stock DESC, nombre ASC");
    }
    $productos = $stmt->fetchAll();
} catch (PDOException $e) {
    $productos = [];
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <?php include_once 'includes/headmenu.php'; ?>
    </head>
    <body>

        <nav class="navbar">
            <a href="index.php" class="logo">🧁 Exquisita</a>
            <div class="nav-links">
                <a href="index.php">Inicio</a>
                <a href="menu.php" style="color: var(--primary);">Menú</a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['user_role'] === 'admin' || $_SESSION['user_role'] === 'staff'): ?>
                        <a href="admin_pedidos.php" class="btn-cocina">👨‍🍳 Cocina</a>
                    <?php else: ?>
                        <a href="perfil.php" class="user-chip">👤 <?php echo explode(' ', $_SESSION['user_name'])[0]; ?></a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" style="font-weight: bold;">Ingresar</a>
                <?php endif; ?>
            </div>
        </nav>

        <header class="menu-header">
            <h1>Nuestra Carta</h1>
            <p>Explora sabores artesanales hechos con pasión</p>
        </header>

        <section class="filters">
            <a href="menu.php" class="filter-btn <?php echo!$cat_id ? 'active' : ''; ?>">
                ✨ Todos
            </a>

            <?php foreach ($categorias as $cat): ?>
                <a href="menu.php?categoria=<?php echo $cat['id']; ?>" 
                   class="filter-btn <?php echo $cat_id == $cat['id'] ? 'active' : ''; ?>">
                       <?php echo htmlspecialchars($cat['nombre']); ?>
                </a>
            <?php endforeach; ?>
        </section>


        <main class="menu-container">

            <?php if (count($productos) > 0): ?>
                <?php foreach ($productos as $prod): ?>
                    <?php $agotado = ($prod['stock'] <= 0); ?>

                    <article class="product-card <?php echo $agotado ? 'out-of-stock' : ''; ?>">

                        <div class="img-container">
                            <img src="uploads/<?php echo htmlspecialchars($prod['imagen_principal']); ?>" 
                                 alt="<?php echo htmlspecialchars($prod['nombre']); ?>" 
                                 class="card-img"
                                 onerror="">

                            <?php if ($agotado): ?>
                                <span class="badge-out">AGOTADO</span>
                            <?php endif; ?>
                        </div>

                        <div class="card-body">
                            <a href="producto.php?id=<?php echo $prod['id']; ?>" class="card-title">
                                <?php echo htmlspecialchars($prod['nombre']); ?>
                            </a>

                            <p class="card-desc">
                                <?php echo htmlspecialchars($prod['descripcion_corta']); ?>
                            </p>

                            <div class="card-footer">
                                <span class="price">$<?php echo number_format($prod['precio'], 2); ?></span>

                                <a href="producto.php?id=<?php echo $prod['id']; ?>" class="btn-add" title="Ver detalle">
                                    +
                                </a>
                            </div>
                        </div>

                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
                    <h3 style="color: #ccc;">No encontramos productos en esta categoría 🥐</h3>
                    <br>
                    <a href="menu.php" style="color: var(--primary); font-weight: bold;">Ver todo el menú</a>
                </div>
            <?php endif; ?>

        </main>

        <footer>
            <?php include_once 'includes/footer.php'; ?>
        </footer>
    </body>
</html>