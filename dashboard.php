<?php
session_start();
require 'config/db.php';

// 1. Seguridad
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'staff'])) {
    header('Location: login.php');
    exit;
}

// 2. OBTENER LAS MÉTRICAS (KPIs)

try {
    // A. Total de Ventas (Dinero real de pedidos no cancelados)
    $stmt = $pdo->query("SELECT SUM(total) FROM pedidos WHERE estado != 'cancelado'");
    $total_ventas = $stmt->fetchColumn() ?: 0;

    // B. Pedidos Pendientes (Urgente)
    $stmt = $pdo->query("SELECT COUNT(*) FROM pedidos WHERE estado = 'pendiente'");
    $pendientes = $stmt->fetchColumn();

    // C. Productos con Poco Stock (< 5 unidades)
    $stmt = $pdo->query("SELECT COUNT(*) FROM productos WHERE stock <= 5 AND activo = 1");
    $stock_bajo = $stmt->fetchColumn();

    // D. Total de Clientes
    $stmt = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'cliente'");
    $total_clientes = $stmt->fetchColumn();

    // E. Últimos 5 Pedidos (Para la tabla resumen)
    $stmt = $pdo->query("
        SELECT p.*, u.nombre_completo 
        FROM pedidos p 
        JOIN usuarios u ON p.usuario_id = u.id 
        ORDER BY fecha_pedido DESC LIMIT 5
    ");
    $ultimos_pedidos = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error calculando métricas: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Dashboard | La Cocina</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        /* --- ESTILOS RED VELVET --- */
        :root {
            --primary: #9e2a2b;
            --primary-dark: #540b0e;
            --accent: #e09f3e;
            --bg-light: #fff8f0;
            --text: #3e2723;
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

        /* Sidebar */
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
            margin-bottom: 40px;
            color: var(--accent);
            font-weight: bold;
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

        .menu-item:hover,
        .menu-item.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-left: 4px solid var(--accent);
        }

        /* Contenido Principal */
        .main-content {
            margin-left: 260px;
            padding: 40px;
            width: 100%;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .subtitle {
            color: #888;
            margin-bottom: 40px;
        }

        /* GRID DE TARJETAS */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-bottom: 4px solid transparent;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .card-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            display: block;
        }

        .card-title {
            font-size: 0.9rem;
            color: #888;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .card-value {
            font-size: 2rem;
            font-weight: bold;
            color: var(--text);
            margin-top: 5px;
        }

        /* Colores específicos para bordes de tarjetas */
        .card-sales {
            border-color: var(--accent);
        }

        .card-pending {
            border-color: #ef6c00;
        }

        .card-stock {
            border-color: #c62828;
        }

        .card-users {
            border-color: #1565c0;
        }

        /* TABLA RESUMEN */
        .recent-orders {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .recent-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn-link {
            text-decoration: none;
            color: var(--primary);
            font-weight: bold;
            font-size: 0.9rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 10px;
            color: #888;
            border-bottom: 2px solid #eee;
            font-size: 0.85rem;
        }

        td {
            padding: 15px 10px;
            border-bottom: 1px solid #f9f9f9;
            font-size: 0.95rem;
        }

        /* Badges pequeños para la tabla */
        .badge-mini {
            padding: 4px 8px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .st-pendiente {
            background: #fff3e0;
            color: #ef6c00;
        }

        .st-entregado {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .st-cancelado {
            background: #ffebee;
            color: #c62828;
        }

        .st-horno {
            background: #fce4ec;
            color: #c2185b;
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
            <a href="dashboard.php" class="menu-item active">Inicio / Resumen</a>
            <a href="admin_productos.php" class="menu-item">📦 Mis Productos</a>
            <a href="admin_pedidos.php" class="menu-item">📋 Pedidos</a>
            <a href="admin_clientes.php" class="menu-item">👥 Clientes</a>
            <a href="admin_testimonios.php" class="menu-item">🌟 Reseñas</a>
            <a href="#" class="menu-item" style="margin-top: 50px;">⚙️ Configuración</a>
            <a href="logout.php" class="menu-item">🚪 Cerrar Sesión</a>
        </nav>
    </div>

    <div class="main-content">
        <h1>¡Hola, <?php echo explode(' ', $_SESSION['user_name'])[0]; ?>!</h1>
        <p class="subtitle">Aquí tienes el resumen de tu imperio dulce hoy.</p>

        <div class="kpi-grid">

            <div class="card card-sales">
                <span class="card-icon">💰</span>
                <span class="card-title">Ingresos Totales</span>
                <div class="card-value">$<?php echo number_format($total_ventas, 2); ?></div>
            </div>

            <div class="card card-pending">
                <span class="card-icon">🔔</span>
                <span class="card-title">Pedidos Pendientes</span>
                <div class="card-value"><?php echo $pendientes; ?></div>
            </div>

            <div class="card card-stock">
                <span class="card-icon">📉</span>
                <span class="card-title">Stock Bajo</span>
                <div class="card-value"><?php echo $stock_bajo; ?></div>
            </div>

            <div class="card card-users">
                <span class="card-icon">👥</span>
                <span class="card-title">Clientes Felices</span>
                <div class="card-value"><?php echo $total_clientes; ?></div>
            </div>

        </div>

        <div class="recent-orders">
            <div class="recent-header">
                <h3>Recién salidos del horno (Últimos pedidos)</h3>
                <a href="admin_pedidos.php" class="btn-link">Ver todos &rarr;</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($ultimos_pedidos) > 0): ?>
                        <?php foreach ($ultimos_pedidos as $p): ?>
                            <tr>
                                <td style="font-weight: bold;">#<?php echo $p['codigo_pedido']; ?></td>
                                <td><?php echo htmlspecialchars($p['nombre_completo']); ?></td>
                                <td>$<?php echo number_format($p['total'], 2); ?></td>
                                <td>
                                    <?php
                                    $class = 'st-pendiente';
                                    if ($p['estado'] == 'entregado') $class = 'st-entregado';
                                    if ($p['estado'] == 'cancelado') $class = 'st-cancelado';
                                    if ($p['estado'] == 'en_horno') $class = 'st-horno';
                                    ?>
                                    <span class="badge-mini <?php echo $class; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $p['estado'])); ?>
                                    </span>
                                </td>
                                <td style="color: #888; font-size: 0.8rem;">
                                    <?php echo date('d/m H:i', strtotime($p['fecha_pedido'])); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center;">Aún no hay movimiento en la cocina 🦗</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</body>

</html>