<?php
session_start();
require 'config/db.php';

if (!isset($_GET['id']) || !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$producto_id = $_GET['id'];
$cantidad = $_GET['cantidad'] ?? 1;

// Traer producto
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = :id");
$stmt->execute(['id' => $producto_id]);
$producto = $stmt->fetch();
$total = $producto['precio'] * $cantidad;
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Finalizar Pedido | Pastelería</title>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
        <style>
            /* --- ESTILOS CORREGIDOS --- */
            :root {
                --primary: #9e2a2b;
                --bg: #fff8f0;
                --text: #3e2723;
            }

            /* 1. RESETEO IMPORTANTE: Esto evita que los inputs se salgan de la caja */
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box; /* <--- LA CLAVE MÁGICA */
            }

            body {
                font-family: 'Lato', sans-serif;
                background: var(--bg);
                color: var(--text);
                padding: 40px;
            }

            .checkout-container {
                max-width: 900px;
                margin: 0 auto;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }

            .card {
                background: white;
                padding: 30px; /* Espacio interno de la tarjeta */
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.05);
                overflow: hidden; /* Evita desbordamientos */
            }

            h1, h2 {
                font-family: 'Playfair Display', serif;
                color: var(--primary);
                margin-bottom: 20px;
            }
            .summary-img {
                width: 80px;
                height: 80px;
                border-radius: 10px;
                object-fit: cover;
            }
            .summary-item {
                display: flex;
                gap: 15px;
                align-items: center;
                margin-bottom: 20px;
                border-bottom: 1px solid #eee;
                padding-bottom: 20px;
            }

            .form-group {
                margin-bottom: 20px;
            }
            label {
                display: block;
                margin-bottom: 8px;
                font-weight: bold;
                font-size: 0.9rem;
            }

            /* 2. AJUSTE DE INPUTS */
            input, select, textarea {
                width: 100%;           /* Ocupa todo el espacio disponible */
                max-width: 100%;       /* Asegura que NUNCA sea más ancho que el padre */
                padding: 12px;
                border: 1px solid #ccc;
                border-radius: 8px;
                font-family: inherit;
                background-color: #fff;
                display: block;        /* Asegura que se comporten como bloque */
            }

            /* 3. TEXTAREA FIJO */
            textarea {
                resize: none; /* Quita la esquinita de arrastrar */
            }

            /* Input de fecha específico para que se vea consistente */
            input[type="date"] {
                /* Un poco más de altura para que los iconos del navegador no se vean apretados */
                min-height: 45px;
            }

            .total-row {
                display: flex;
                justify-content: space-between;
                font-size: 1.5rem;
                font-weight: bold;
                color: var(--primary);
                margin-top: 20px;
            }
            .btn-pay {
                background: var(--primary);
                color: white;
                width: 100%;
                padding: 15px;
                border: none;
                border-radius: 10px;
                font-size: 1.1rem;
                font-weight: bold;
                cursor: pointer;
                margin-top: 20px;
                transition: 0.3s;
            }
            .btn-pay:hover {
                opacity: 0.9;
                transform: translateY(-2px);
            }

            /* Responsivo */
            @media (max-width: 768px) {
                .checkout-container {
                    grid-template-columns: 1fr;
                }
                body {
                    padding: 20px;
                }
            }
        </style>
    </head>
    <body>

        <div class="checkout-container">

            <div class="card">
                <h1>Finalizar Compra</h1>
                <form action="procesar_pedido.php" method="POST">
                    <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                    <input type="hidden" name="cantidad" value="<?php echo $cantidad; ?>">

                    <div class="form-group">
                        <label>🚚 Tipo de Entrega</label>
                        <select name="tipo_entrega" id="tipoEntrega">
                            <option value="pickup">Recojo en Tienda (Gratis)</option>
                            <option value="delivery">Delivery (Envío a domicilio)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>📅 Fecha de Entrega</label>
                        <input type="date" name="fecha_dia" required min="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="form-group">
                        <label>⏰ Hora Aproximada</label>
                        <select name="hora_seleccionada" id="horaEntrega" required>
                        </select>
                        
                    </div>

                    <div class="form-group" id="divDireccion" style="display: none;">
                        <label>📍 Dirección de Envío</label>
                        <input type="text" name="direccion_envio" placeholder="Av. Principal 123, Dpto 401...">
                    </div>

                    <!-- agregado por carlos -->
                    <div class="form-group" id="divZonaEnvio" style="display: none;">
                        <label>🗺️ Zona de Reparto</label>
                        <select name="zona_envio" id="zonaEnvio">
                            <option value="" selected disabled>Selecciona tu zona de envío</option>
                            <option value="zona_cercana">Zona Cercana ($8.00)</option>
                            <option value="zona_intermedia">Zona Intermedia ($15.00)</option>
                            <option value="zona_lejana">Zona Lejana ($25.00)</option>
                        </select>
                        <small style="color: #666; display:block; margin-top:5px;">El costo de envío se añadirá al total automáticamente.</small>
                    </div>
                    <!-- hasta acá por carlos -->

                    <div class="form-group">
                        <label>💳 Método de Pago</label>
                        <select name="metodo_pago">
                            <option value="yape">Yape / Plin</option>
                            <option value="transferencia">Transferencia Bancaria</option>
                            <option value="efectivo">Efectivo contra-entrega</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>📝 Notas (Opcional)</label>
                        <textarea name="notas" placeholder="Ej: Dedicatoria..." rows="3"></textarea>
                    </div>

                    <button type="submit" class="btn-pay">Confirmar Pedido</button>
                </form>
            </div>

            <div class="card" style="height: fit-content;">
                <h2>Resumen</h2>

                <input type="hidden" id="productoTotal" value="<?php echo $total; ?>">

                <div class="summary-item">
                    <img src="uploads/<?php echo htmlspecialchars($producto['imagen_principal']); ?>" class="summary-img" onerror="this.src='https://via.placeholder.com/80'">
                    <div>
                        <strong><?php echo htmlspecialchars($producto['nombre']); ?></strong><br>
                        <small>Cant: <?php echo $cantidad; ?></small>
                    </div>
                    <div style="margin-left: auto;">$<?php echo number_format($total, 2); ?></div>
                </div>
                 
                <div style="display: flex; justify-content: space-between; margin-top: 10px; padding-bottom: 5px; border-bottom: 1px dashed #ddd;">
                    <span>Costo de Envío:</span>
                    <span id="costoEnvio">$0.00</span>
                </div>

                <div class="total-row">
                    <span>Total a Pagar:</span>
                    <span id="totalFinal">$<?php echo number_format($total, 2); ?></span>
                </div>
            </div>

        </div>

        <script src="js/checkout.js"></script>

    </body>
</html>