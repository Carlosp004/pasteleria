<?php
session_start();
require 'config/db.php';

// 1. Seguridad
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'staff'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: admin_pedidos.php');
    exit;
}

$id_pedido = $_GET['id'];

// 2. Obtener Datos del Pedido (Cabecera)
$stmt = $pdo->prepare("SELECT p.*, u.nombre_completo, u.email, u.telefono 
                       FROM pedidos p 
                       JOIN usuarios u ON p.usuario_id = u.id 
                       WHERE p.id = :id");
$stmt->execute(['id' => $id_pedido]);
$pedido = $stmt->fetch();

if (!$pedido) die("Pedido no encontrado");

// 3. Obtener Productos del Pedido (Detalle)
$stmtDetalle = $pdo->prepare("SELECT dp.*, pr.nombre, pr.imagen_principal 
                              FROM detalle_pedidos dp 
                              JOIN productos pr ON dp.producto_id = pr.id 
                              WHERE dp.pedido_id = :id");
$stmtDetalle->execute(['id' => $id_pedido]);
$items = $stmtDetalle->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle Pedido #<?php echo $pedido['codigo_pedido']; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* --- ESTILOS GENERALES --- */
        :root {
            --primary: #9e2a2b;
            --bg-light: #fff8f0;
            --text: #3e2723;
            --accent: #e09f3e;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; background-color: var(--bg-light); color: var(--text); display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar { width: 260px; background: linear-gradient(180deg, var(--primary) 0%, #540b0e 100%); color: white; padding: 20px; position: fixed; height: 100%; }
        .brand { font-family: 'Playfair Display', serif; font-size: 24px; margin-bottom: 40px; color: var(--accent); }
        .menu-item { display: block; padding: 15px; color: rgba(255,255,255,0.8); text-decoration: none; margin-bottom: 5px; border-radius: 10px; }
        .menu-item:hover { background: rgba(255,255,255,0.15); color: white; }

        /* Main Content */
        .main-content { margin-left: 260px; padding: 40px; width: 100%; }

        /* Header de la página */
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        h1 { font-family: 'Playfair Display', serif; color: var(--primary); }
        
        .btn-back { text-decoration: none; color: #666; font-weight: bold; display: flex; align-items: center; gap: 5px; }
        .btn-print { background: #333; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; display: flex; align-items: center; gap: 5px; }
        .btn-print:hover { background: black; }

        /* GRID DE INFORMACIÓN */
        .order-grid { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; }

        /* Tarjetas */
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 20px; }
        h3 { border-bottom: 2px solid var(--bg-light); padding-bottom: 10px; margin-bottom: 15px; color: var(--primary); }

        /* Datos del cliente */
        .info-row { margin-bottom: 12px; font-size: 0.95rem; }
        .info-label { font-weight: bold; color: #888; display: block; font-size: 0.8rem; }
        
        /* Notas del cliente (Destacado) */
        .notes-box { background: #fff3cd; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107; margin-top: 20px; }
        .notes-title { font-weight: bold; color: #856404; margin-bottom: 5px; }

        /* Tabla de productos */
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 10px; color: #888; font-size: 0.85rem; border-bottom: 1px solid #eee; }
        td { padding: 15px 10px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .thumb { width: 50px; height: 50px; border-radius: 5px; object-fit: cover; margin-right: 10px; vertical-align: middle; }
        .total-highlight { font-size: 1.5rem; font-weight: bold; color: var(--primary); text-align: right; margin-top: 20px; }

        /* --- ESTILOS PARA IMPRESIÓN (Ctrl + P) --- */
        @media print {
            .sidebar, .btn-print, .btn-back { display: none !important; }
            .main-content { margin: 0; padding: 0; width: 100%; }
            body { background: white; }
            .card { box-shadow: none; border: 1px solid #ddd; }
            .order-grid { display: block; } /* Una sola columna al imprimir */
            .card { break-inside: avoid; } /* No cortar tarjetas a la mitad */
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand"><span>🧁</span> Pastelería</div>
        <nav>
            <a href="admin_pedidos.php" class="menu-item">&larr; Volver a Pedidos</a>
            <a href="dashboard.php" class="menu-item">Inicio</a>
        </nav>
    </div>

    <div class="main-content">
        
        <div class="page-header">
            <div>
                <a href="admin_pedidos.php" class="btn-back">&larr; Regresar</a>
                <h1 style="margin-top: 10px;">Orden #<?php echo $pedido['codigo_pedido']; ?></h1>
                <span style="background: #eee; padding: 5px 10px; border-radius: 15px; font-size: 0.8rem;">
                    Fecha Solicitud: <?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?>
                </span>
            </div>
            <button onclick="window.print()" class="btn-print">🖨️ Imprimir Comanda</button>
        </div>

        <div class="order-grid">
            
            <div>
                <div class="card">
                    <h3>👤 Cliente</h3>
                    <div class="info-row">
                        <span class="info-label">Nombre:</span>
                        <?php echo htmlspecialchars($pedido['nombre_completo']); ?>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email:</span>
                        <?php echo htmlspecialchars($pedido['email']); ?>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Teléfono:</span>
                        <?php echo htmlspecialchars($pedido['telefono'] ?? 'No registrado'); ?>
                    </div>
                </div>

                <div class="card">
                    <h3>🚚 Datos de Entrega</h3>
                    
                    <div class="info-row">
                        <span class="info-label">Tipo:</span>
                        <?php if($pedido['tipo_entrega'] == 'delivery'): ?>
                            <strong style="color: var(--primary);">🛵 Delivery a Domicilio</strong>
                        <?php else: ?>
                            <strong style="color: green;">🏪 Recojo en Tienda</strong>
                        <?php endif; ?>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Fecha y Hora Programada:</span>
                        <strong style="font-size: 1.1rem;">
                            <?php echo date('d/m/Y - H:i', strtotime($pedido['fecha_entrega'])); ?>
                        </strong>
                    </div>

                    <?php if($pedido['tipo_entrega'] == 'delivery'): ?>
                        <div class="info-row" style="background: #f9f9f9; padding: 10px; border-radius: 5px;">
                            <span class="info-label">Dirección:</span>
                            <?php echo htmlspecialchars($pedido['direccion_envio']); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if(!empty($pedido['notas_cliente'])): ?>
                    <div class="notes-box">
                        <div class="notes-title">📝 Notas del Cliente:</div>
                        <?php echo nl2br(htmlspecialchars($pedido['notas_cliente'])); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div>
                <div class="card">
                    <h3>🍰 Contenido del Pedido</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th style="text-align: center;">Cant.</th>
                                <th style="text-align: right;">Precio Unit.</th>
                                <th style="text-align: right;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($items as $item): ?>
                                <tr>
                                    <td>
                                        <img src="uploads/<?php echo htmlspecialchars($item['imagen_principal']); ?>" class="thumb" onerror="this.style.display='none'">
                                        <?php echo htmlspecialchars($item['nombre']); ?>
                                    </td>
                                    <td style="text-align: center; font-weight: bold;">
                                        x<?php echo $item['cantidad']; ?>
                                    </td>
                                    <td style="text-align: right;">
                                        $<?php echo number_format($item['precio_unitario'], 2); ?>
                                    </td>
                                    <td style="text-align: right; font-weight: bold;">
                                        $<?php echo number_format($item['subtotal'], 2); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="total-highlight">
                        Total a Cobrar: $<?php echo number_format($pedido['total'], 2); ?>
                    </div>
                    
                    <div style="margin-top: 20px; text-align: right; font-size: 0.9rem; color: #666;">
                        Método de Pago: <strong><?php echo ucfirst($pedido['metodo_pago']); ?></strong>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>