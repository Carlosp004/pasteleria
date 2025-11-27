<?php
session_start();
require 'config/db.php'; // Asegúrate de que esta ruta sea correcta
// 1. Seguridad: Solo Admin o Staff
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'staff'])) {
    header('Location: login.php');
    exit;
}

// 2. Lógica para APROBAR/RECHAZAR una reseña
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['id'])) {
    $id = (int) $_POST['id'];
    // Si la acción es 'aprobar', aprobado = 1. Si es 'rechazar', aprobado = -1.
    $aprobado_val = ($_POST['action'] === 'aprobar') ? 1 : -1;

    try {
        $stmt = $pdo->prepare("UPDATE testimonios SET aprobado = :val WHERE id = :id");
        $stmt->execute([':val' => $aprobado_val, ':id' => $id]);

        // Redirigir para evitar re-envío del formulario
        header('Location: admin_testimonios.php?status=success');
        exit;
    } catch (PDOException $e) {
        // En caso de error, puedes guardar el mensaje en la sesión o usar error_log
        error_log("Error al actualizar reseña: " . $e->getMessage());
        header('Location: admin_testimonios.php?status=error');
        exit;
    }
}

// 3. Traer todas las reseñas PENDIENTES (aprobado = 0)
try {
    $sql = "SELECT 
                t.*, 
                p.nombre AS nombre_producto 
            FROM testimonios t 
            JOIN productos p ON t.producto_id = p.id 
            WHERE t.aprobado = 0 
            ORDER BY t.fecha_creacion DESC";

    $stmt = $pdo->query($sql);
    $reseñas_pendientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Si la tabla no existe o hay error de JOIN, evitar que la página falle.
    $reseñas_pendientes = [];
}

// 4. Contar todas las reseñas (aprobadas, rechazadas, pendientes)
try {
    $total_pendientes = $pdo->query("SELECT COUNT(*) FROM testimonios WHERE aprobado = 0")->fetchColumn();
    $total_aprobadas = $pdo->query("SELECT COUNT(*) FROM testimonios WHERE aprobado = 1")->fetchColumn();
    $total_rechazadas = $pdo->query("SELECT COUNT(*) FROM testimonios WHERE aprobado = -1")->fetchColumn();
} catch (PDOException $e) {
    $total_pendientes = 0;
    $total_aprobadas = 0;
    $total_rechazadas = 0;
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Gestión de Reseñas | La Cocina</title>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
        <style>
            /* --- ESTILOS DE admin_pedidos.php COPIADOS AQUÍ PARA CONSISTENCIA --- */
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
                color: rgba(255,255,255,0.8);
                text-decoration: none;
                margin-bottom: 5px;
                border-radius: 10px;
                transition: 0.3s;
            }
            .menu-item:hover, .menu-item.active {
                background: rgba(255,255,255,0.15);
                color: white;
                border-left: 4px solid var(--accent);
            }

            /* Main */
            .main-content {
                margin-left: 260px;
                padding: 40px;
                width: 100%;
            }
            h1 {
                font-family: 'Playfair Display', serif;
                color: var(--primary);
                margin-bottom: 30px;
                font-size: 2rem;
            }

            /* Tarjeta de Reseña */
            .reseña-card {
                background: white;
                border-radius: 15px;
                padding: 25px;
                margin-bottom: 20px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.08);
                display: flex;
                gap: 20px;
            }
            .reseña-info {
                flex: 1;
            }
            .reseña-actions {
                display: flex;
                flex-direction: column;
                gap: 10px;
                padding-left: 20px;
                border-left: 1px solid #eee;
            }
            .reseña-card strong {
                color: var(--primary);
            }
            .reseña-card h3 {
                font-size: 1.1rem;
                margin-bottom: 10px;
                color: var(--primary-dark);
            }
            .reseña-comentario {
                background: var(--bg-light);
                padding: 15px;
                border-radius: 8px;
                margin-top: 15px;
                border-left: 3px solid var(--accent);
                line-height: 1.6;
            }
            .btn-action {
                padding: 10px 15px;
                border: none;
                cursor: pointer;
                border-radius: 8px;
                font-weight: bold;
                transition: background-color 0.2s;
            }
            .btn-aprobar {
                background: #4CAF50;
                color: white;
            }
            .btn-aprobar:hover {
                background: #45a049;
            }
            .btn-rechazar {
                background: #f44336;
                color: white;
            }
            .btn-rechazar:hover {
                background: #d32f2f;
            }

            /* Contadores */
            .counters-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 20px;
                margin-bottom: 40px;
            }
            .counter-box {
                background: white;
                padding: 20px;
                border-radius: 10px;
                text-align: center;
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            }
            .counter-box h3 {
                font-size: 2rem;
                margin-bottom: 5px;
                font-family: 'Playfair Display', serif;
            }
            .counter-box p {
                color: #888;
            }
            .stars {
                color: var(--accent);
                font-size: 1.2rem;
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
                <a href="admin_productos.php" class="menu-item">📦 Mis Productos</a>
                <a href="admin_pedidos.php" class="menu-item">📋 Pedidos</a>
                <a href="admin_clientes.php" class="menu-item">👥 Clientes</a>
                <a href="admin_testimonios.php" class="menu-item active">🌟 Reseñas</a>
                <a href="#" class="menu-item" style="margin-top: 50px;">⚙️ Configuración</a>
                <a href="logout.php" class="menu-item">🚪 Cerrar Sesión</a>
            </nav>
        </div>

        <div class="main-content">
            <h1>Gestión de Reseñas</h1>

            <div class="counters-grid">
                <div class="counter-box" style="border-top: 4px solid #ef6c00;">
                    <h3><?php echo $total_pendientes; ?></h3>
                    <p>Pendientes</p>
                </div>
                <div class="counter-box" style="border-top: 4px solid #4CAF50;">
                    <h3><?php echo $total_aprobadas; ?></h3>
                    <p>Aprobadas</p>
                </div>
                <div class="counter-box" style="border-top: 4px solid #f44336;">
                    <h3><?php echo $total_rechazadas; ?></h3>
                    <p>Rechazadas</p>
                </div>
            </div>

            <h2>⭐ Reseñas Pendientes de Aprobación</h2>
            <hr style="margin-bottom: 30px;">

            <?php if (count($reseñas_pendientes) > 0): ?>
                <?php foreach ($reseñas_pendientes as $reseña): ?>
                    <div class="reseña-card">
                        <div class="reseña-info">
                            <h3>Reseña ID #<?php echo $reseña['id']; ?></h3>
                            <p>👤 Cliente: <strong><?php echo htmlspecialchars($reseña['user_name']); ?></strong></p>
                            <p>🎂 Producto: <strong><?php echo htmlspecialchars($reseña['nombre_producto']); ?></strong></p>

                            <div style="margin: 10px 0;">
                                <span class="stars">
                                    <?php
                                    $rating = $reseña['calificacion'];
                                    for ($i = 1; $i <= 5; $i++):
                                        echo ($i <= $rating) ? '★' : '☆';
                                    endfor;
                                    ?>
                                </span> 
                                (<?php echo $rating; ?>/5)
                            </div>

                            <div class="reseña-comentario">
                                <p><?php echo nl2br(htmlspecialchars($reseña['comentario'])); ?></p>
                            </div>

                            <?php if (!empty($reseña['ruta_foto'])): ?>
                                <div style="margin-top: 15px;">
                                    <small>Foto adjunta:</small><br>
                                    <img src="<?php echo htmlspecialchars($reseña['ruta_foto']); ?>" 
                                         alt="Foto del cliente" 
                                         style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px; margin-top: 5px;">
                                </div>
                            <?php endif; ?>

                            <small style="display: block; margin-top: 15px; color: #888;">
                                Enviada el: <?php echo date('d/m/Y H:i', strtotime($reseña['fecha_creacion'])); ?>
                            </small>
                        </div>

                        <div class="reseña-actions">
                            <form method="POST">
                                <input type="hidden" name="id" value="<?php echo $reseña['id']; ?>">
                                <button type="submit" name="action" value="aprobar" class="btn-action btn-aprobar">✅ Aprobar</button>
                            </form>
                            <form method="POST">
                                <input type="hidden" name="id" value="<?php echo $reseña['id']; ?>">
                                <button type="submit" name="action" value="rechazar" class="btn-action btn-rechazar">❌ Rechazar</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="reseña-card" style="text-align: center;">
                    <p>🎉 ¡No hay reseñas pendientes de aprobación! Todos los clientes son felices.</p>
                </div>
            <?php endif; ?>
        </div>
    </body>
</html>