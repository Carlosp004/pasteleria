<?php
session_start();
require 'config/db.php';

// Seguridad: Solo usuarios logueados
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = $_SESSION['user_id'];

// Consultar mis pedidos
try {
    $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE usuario_id = :uid ORDER BY fecha_pedido DESC");
    $stmt->execute(['uid' => $uid]);
    $mis_pedidos = $stmt->fetchAll();
} catch (PDOException $e) {
    $mis_pedidos = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Cuenta | Pastelería</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Estilos Red Velvet Base */
        :root { --primary: #9e2a2b; --bg: #fff8f0; --text: #3e2723; --accent: #e09f3e; }
        body { font-family: 'Lato', sans-serif; background: var(--bg); color: var(--text); margin: 0; }
        
        /* Navbar simple */
        .navbar { background: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .logo { font-family: 'Playfair Display', serif; font-weight: bold; color: var(--primary); text-decoration: none; font-size: 1.2rem; }
        
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        
        .header-profile { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        h1 { font-family: 'Playfair Display', serif; color: var(--primary); margin: 0; }
        
        /* Tarjeta de Pedido */
        .order-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.03);
            border: 1px solid #eee;
            transition: 0.3s;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        .order-card:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(0,0,0,0.08); }

        .order-info h3 { margin: 0 0 5px 0; color: #333; font-size: 1.1rem; }
        .order-date { color: #888; font-size: 0.9rem; }
        
        .order-status {
            padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase;
        }
        .status-pendiente { background: #fff3e0; color: #ef6c00; }
        .status-en_horno { background: #fce4ec; color: #c2185b; }
        .status-listo_recojo { background: #e8f5e9; color: #2e7d32; }
        .status-entregado { background: #eee; color: #555; }

        .order-total { font-size: 1.2rem; font-weight: bold; color: var(--primary); }

        .btn-logout { color: #d62828; text-decoration: none; font-weight: bold; border: 1px solid #d62828; padding: 8px 15px; border-radius: 8px; transition: 0.3s; }
        .btn-logout:hover { background: #d62828; color: white; }

        .btn-view { background: var(--bg); color: var(--text); text-decoration: none; padding: 8px 15px; border-radius: 8px; font-size: 0.9rem; font-weight: bold; }
        .btn-view:hover { background: #e0e0e0; }
        
        @media(max-width: 600px) { .order-card { flex-direction: column; align-items: flex-start; } }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">🧁 Volver a la Tienda</a>
        <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
    </nav>

    <div class="container">
        <div class="header-profile">
            <div>
                <h1>Hola, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h1>
                <p>Aquí puedes ver el estado de tus antojos.</p>
            </div>
        </div>

        <?php if(count($mis_pedidos) > 0): ?>
            <?php foreach($mis_pedidos as $p): ?>
                <div class="order-card">
                    
                    <div class="order-info">
                        <h3>Pedido #<?php echo $p['codigo_pedido']; ?></h3>
                        <div class="order-date">
                            📅 Entrega: <?php echo date('d/m/Y - H:i', strtotime($p['fecha_entrega'])); ?>
                        </div>
                        <div style="margin-top: 5px;">
                            <?php if($p['tipo_entrega'] == 'delivery'): ?>
                                🛵 Delivery
                            <?php else: ?>
                                🏪 Recojo en tienda
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <span class="order-status status-<?php echo $p['estado']; ?>">
                            <?php 
                                // Reemplaza guiones bajos por espacios y pone mayúscula
                                echo ucfirst(str_replace('_', ' ', $p['estado'])); 
                            ?>
                        </span>
                    </div>

                    <div style="text-align: right;">
                        <div class="order-total">$<?php echo number_format($p['total'], 2); ?></div>
                        </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 60px; background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.03);">
                <h2 style="color: #ccc;">Aún no tienes pedidos 🍰</h2>
                <p>¡Nuestros hornos están esperando por ti!</p>
                <a href="menu.php" style="display: inline-block; margin-top: 20px; background: var(--primary); color: white; padding: 12px 25px; text-decoration: none; border-radius: 30px; font-weight: bold;">
                    Ver el Menú
                </a>
            </div>
        <?php endif; ?>
        
    </div>

</body>
</html>