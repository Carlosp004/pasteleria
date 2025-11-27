<nav class="navbar">
    <a href="index.php" class="logo">🧁 Exquisita</a>
    <div class="nav-links">
        <a href="index.php">Inicio</a>
        <a href="#catalogo">Menú</a>

        <?php if (isset($_SESSION['user_id'])): ?>

            <?php if ($_SESSION['user_role'] === 'admin' || $_SESSION['user_role'] === 'staff'): ?>
                <a href="admin_pedidos.php" class="btn-cocina">
                    👨‍🍳 Ir a Cocina
                </a>

            <?php else: ?>
                <a href="perfil.php" class="user-chip">
                    <span>👤 Hola, <?php echo explode(' ', $_SESSION['user_name'])[0]; ?></span>
                </a>
            <?php endif; ?>

        <?php else: ?>
            <a href="login.php" class="btn-login">Ingresar / Registrarse</a>
        <?php endif; ?>
    </div>
</nav>