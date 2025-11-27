<?php
session_start();
require 'config/db.php';

// 1. Seguridad
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'staff'])) {
    header('Location: login.php');
    exit;
}

// 2. Lógica para CAMBIAR ESTADO (Si se envió el formulario pequeño)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pedido_id'], $_POST['nuevo_estado'])) {
    $pid = $_POST['pedido_id'];
    $estado = $_POST['nuevo_estado'];
    
    $stmt = $pdo->prepare("UPDATE pedidos SET estado = :estado WHERE id = :id");
    $stmt->execute(['estado' => $estado, 'id' => $pid]);
    
    // Recargar para ver cambios
    header('Location: admin_pedidos.php?msg=actualizado');
    exit;
}

// 3. Consultar Pedidos (Uniendo con Usuarios para ver quién compró)
try {
    $sql = "SELECT p.*, u.nombre_completo, u.email 
            FROM pedidos p 
            JOIN usuarios u ON p.usuario_id = u.id 
            ORDER BY p.fecha_pedido DESC"; // Los más recientes primero
    $stmt = $pdo->query($sql);
    $pedidos = $stmt->fetchAll();
} catch (PDOException $e) {
    $pedidos = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Pedidos | La Cocina</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* --- TEMA RED VELVET (Igual que admin_productos.php) --- */
        :root {
            --primary: #9e2a2b;
            --primary-dark: #540b0e;
            --accent: #e09f3e;
            --bg-light: #fff8f0;
            --text: #3e2723;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; background-color: var(--bg-light); color: var(--text); display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar { width: 260px; background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; padding: 20px; position: fixed; height: 100%; }
        .brand { font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; margin-bottom: 40px; display: flex; align-items: center; gap: 10px; color: var(--accent); }
        .menu-item { display: block; padding: 15px; color: rgba(255,255,255,0.8); text-decoration: none; margin-bottom: 5px; border-radius: 10px; transition: 0.3s; }
        .menu-item:hover, .menu-item.active { background: rgba(255,255,255,0.15); color: white; border-left: 4px solid var(--accent); }

        /* Main */
        .main-content { margin-left: 260px; padding: 40px; width: 100%; }
        
        h1 { font-family: 'Playfair Display', serif; color: var(--primary); margin-bottom: 30px; font-size: 2rem; }

        /* Tabla */
        .table-card { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { background: var(--primary); color: white; padding: 15px; text-align: left; font-weight: 500; font-size: 0.9rem; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 0.95rem; vertical-align: middle; }
        tr:hover { background-color: #fffbf7; }

        /* Badges de Estado */
        .badge { padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase; display: inline-block; }
        .status-pendiente { background: #fff3e0; color: #ef6c00; } /* Naranja */
        .status-pagado { background: #e3f2fd; color: #1565c0; } /* Azul */
        .status-en_horno { background: #fce4ec; color: #c2185b; } /* Rosa fuerte */
        .status-listo_recojo { background: #e8f5e9; color: #2e7d32; } /* Verde */
        .status-entregado { background: #eee; color: #555; } /* Gris */
        .status-cancelado { background: #ffebee; color: #c62828; } /* Rojo */

        /* Formulario pequeño de cambio de estado */
        .status-form { display: flex; gap: 5px; }
        .select-status { padding: 5px; border-radius: 5px; border: 1px solid #ddd; font-size: 0.85rem; cursor: pointer; }
        .btn-save-status { background: var(--primary); color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; font-size: 12px; }
        
        /* Iconos de entrega */
        .delivery-icon { font-size: 1.2rem; margin-right: 5px; }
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
            <a href="admin_productos.php" class="menu-item">📦 Mis Productos</a>
            <a href="admin_pedidos.php" class="menu-item active">📋 Pedidos</a>
            <a href="admin_clientes.php" class="menu-item">👥 Clientes</a>
            <a href="admin_testimonios.php" class="menu-item">🌟 Reseñas</a>
            <a href="#" class="menu-item" style="margin-top: 50px;">⚙️ Configuración</a>
            <a href="logout.php" class="menu-item">🚪 Cerrar Sesión</a>
        </nav>
    </div>

    <div class="main-content">
        <h1>Comandas y Pedidos</h1>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Cliente</th>
                        <th>Entrega Programada</th>
                        <th>Tipo</th>
                        <th>Total</th>
                        <th>Estado Actual</th>
                        <th>Acción Rápida</th>
                        <th>Detalles</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($pedidos) > 0): ?>
                        <?php foreach($pedidos as $p): ?>
                            <tr>
                                <td><strong><?php echo $p['codigo_pedido']; ?></strong></td>
                                
                                <td>
                                    <?php echo htmlspecialchars($p['nombre_completo']); ?><br>
                                    <small style="color:#888;"><?php echo $p['email']; ?></small>
                                </td>
                                
                                <td>
                                    <?php 
                                        // Formato bonito: 21 Nov - 14:00
                                        echo date('d M - H:i', strtotime($p['fecha_entrega'])); 
                                    ?>
                                </td>
                                
                                <td>
                                    <?php if($p['tipo_entrega'] == 'delivery'): ?>
                                        <span title="Delivery">🛵 Domicilio</span>
                                    <?php else: ?>
                                        <span title="Recojo en Tienda">🏪 Tienda</span>
                                    <?php endif; ?>
                                </td>

                                <td style="font-weight: bold; color: var(--primary);">
                                    $<?php echo number_format($p['total'], 2); ?>
                                </td>

                                <td>
                                    <span class="badge status-<?php echo $p['estado']; ?>">
                                        <?php echo str_replace('_', ' ', ucfirst($p['estado'])); ?>
                                    </span>
                                </td>

                                <td>
                                    <form method="POST" class="status-form">
                                        <input type="hidden" name="pedido_id" value="<?php echo $p['id']; ?>">
                                        <select name="nuevo_estado" class="select-status">
                                            <option value="pendiente" <?php echo $p['estado']=='pendiente'?'selected':''; ?>>Pendiente</option>
                                            <option value="en_horno" <?php echo $p['estado']=='en_horno'?'selected':''; ?>>🔥 En Horno</option>
                                            <option value="listo_recojo" <?php echo $p['estado']=='listo_recojo'?'selected':''; ?>>🎁 Listo</option>
                                            <option value="entregado" <?php echo $p['estado']=='entregado'?'selected':''; ?>>✅ Entregado</option>
                                            <option value="cancelado" <?php echo $p['estado']=='cancelado'?'selected':''; ?>>❌ Cancelar</option>
                                        </select>
                                        <button type="submit" class="btn-save-status">💾</button>
                                    </form>
                                </td>

                                <td>
                                    <a href="admin_pedido_detalle.php?id=<?php echo $p['id']; ?>" style="color: var(--accent); font-weight: bold; text-decoration: none;">
                                        Ver 🔎
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" style="text-align:center; padding:40px; color:#999;">
                                No hay pedidos activos. ¡Hora de promocionar! 📢
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>