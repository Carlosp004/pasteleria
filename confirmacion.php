<?php
session_start();
require 'config/db.php'; // Incluir la conexión

$codigo_pedido = $_GET['codigo'] ?? null;
$user_name = $_SESSION['user_name'] ?? 'Cliente';

// 1. OBTENER DETALLES DEL PEDIDO Y EL PRODUCTO A RESEÑAR
if ($codigo_pedido) {
    // Consulta para obtener la fecha de entrega y TODOS los IDs de producto de ese pedido.
    // Usamos el ID de la tabla 'pedidos' para evitar errores de JOIN en pedidos grandes.
    $stmt = $pdo->prepare("SELECT id, fecha_entrega FROM pedidos WHERE codigo_pedido = :codigo");
    $stmt->execute(['codigo' => $codigo_pedido]);
    $pedido_header = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($pedido_header) {
        $fecha_entrega_formateada = date('d/m/Y H:i', strtotime($pedido_header['fecha_entrega']));
        $pedido_id_principal = $pedido_header['id'];

        // 1.1. Obtener la lista de producto_id's asociados a ese pedido
        $stmt_productos = $pdo->prepare("SELECT producto_id FROM detalle_pedidos WHERE pedido_id = :pedido_id");
        $stmt_productos->execute(['pedido_id' => $pedido_id_principal]);
        $productos_del_pedido = $stmt_productos->fetchAll(PDO::FETCH_COLUMN, 0); // Solo extrae la columna 'producto_id'

        $producto_id_a_reseñar = null;

        if (!empty($productos_del_pedido)) {
            // **🌟 LÓGICA DE SELECCIÓN PARA RESEÑA (Corrigiendo el problema de la "Torta de Moka")**
            if (count($productos_del_pedido) > 1) {
                // Si hay varios productos, seleccionamos uno aleatorio para variar el testeo
                $producto_id_a_reseñar = $productos_del_pedido[array_rand($productos_del_pedido)];
            } else {
                // Si solo hay uno, usamos ese
                $producto_id_a_reseñar = $productos_del_pedido[0];
            }
        }

        // 🌟 CLAVE 1: ALMACENAR LA REFERENCIA EN LA SESIÓN
        if (!isset($_SESSION['producto_pendiente_reseña']) && $producto_id_a_reseñar) {
            $_SESSION['producto_pendiente_reseña'] = $producto_id_a_reseñar;
        }
    } else {
        // Si el código de pedido no existe o está mal, redirigir
        header('Location: index.php?error=pedido_no_encontrado');
        exit;
    }
} else {
    // Si no hay código en la URL, se asume que el usuario entró directamente.
    // No salimos con error, simplemente no intentamos guardar variables de sesión nuevas.
}


// 2. Bandera para mostrar el modal: Se basa SÓLO en la SESIÓN
// Si la sesión existe, mostramos el modal (incluso si no vinimos con ?codigo=X en la URL)
$producto_id_a_reseñar = $_SESSION['producto_pendiente_reseña'] ?? null;
$mostrar_modal = $producto_id_a_reseñar !== null;

// En este punto, si $mostrar_modal es true, tenemos $producto_id_a_reseñar listo para el formulario.
// Si deseas mostrar el nombre del producto en el modal, necesitarías otra consulta aquí.
// 3. CONSULTA ADICIONAL: Obtener el nombre del producto para el modal
$nombre_producto_reseña = 'delicia'; // Valor por defecto

if ($mostrar_modal && $producto_id_a_reseñar) {
    try {
        $stmt_nombre = $pdo->prepare("SELECT nombre FROM productos WHERE id = :producto_id");
        $stmt_nombre->execute(['producto_id' => $producto_id_a_reseñar]);
        $nombre_producto_db = $stmt_nombre->fetchColumn();

        if ($nombre_producto_db) {
            $nombre_producto_reseña = $nombre_producto_db;
        }
    } catch (PDOException $e) {
        // En caso de error, mantenemos el valor por defecto 'delicia'
    }
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Pedido Confirmado</title>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght=400;700&display=swap" rel="stylesheet">
        <style>
            :root {
                --primary: #9e2a2b;
                --bg: #fff8f0;
                --text: #3e2723;
            }
            body {
                font-family: 'Lato', sans-serif;
                background: var(--bg);
                color: var(--text);
                padding: 40px;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                flex-direction: column;
                text-align: center;
            }
            h1 {
                color: var(--primary);
                font-family: 'Playfair Display', serif;
                font-size: 3rem;
                margin-bottom: 10px;
            }
            .container {
                background: white;
                padding: 50px;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            }
            .btn-volver {
                color: white;
                background: #e09f3e;
                padding: 15px 30px;
                text-decoration:none;
                border-radius: 30px;
                font-weight:bold;
                display: inline-block;
                margin-top: 30px;
            }
            /* --- ESTILOS DEL MODAL (COPIAR DESDE RESPUESTA ANTERIOR) --- */
            .modal-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.7);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 1000;
                opacity: 0;
                visibility: hidden;
                transition: opacity 0.3s ease-in-out;
            }
            .modal-overlay.active {
                opacity: 1;
                visibility: visible;
            }
            .modal-content {
                background: white;
                padding: 30px;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
                width: 90%;
                max-width: 500px;
                transform: scale(0.9);
                transition: transform 0.3s ease-in-out;
                position: relative;
                text-align: center;
            }
            .modal-overlay.active .modal-content {
                transform: scale(1);
            }
            .modal-close {
                position: absolute;
                top: 15px;
                right: 15px;
                font-size: 1.5rem;
                font-weight: bold;
                cursor: pointer;
                color: #333;
            }
            .modal-title {
                font-family: 'Playfair Display', serif;
                color: var(--primary);
                margin-bottom: 20px;
            }
            .rating-stars {
                display: flex;
                justify-content: center;
                margin: 20px 0;
            }
            .rating-stars input {
                display: none;
            }
            .rating-stars label {
                font-size: 2.5rem;
                color: #ccc;
                cursor: pointer;
                transition: color 0.2s;
            }
            .rating-stars label:hover,
            .rating-stars label:hover ~ label,
            .rating-stars input:checked ~ label {
                color: gold;
            }
            .modal-content textarea {
                width: 100%;
                min-height: 100px;
                padding: 10px;
                border-radius: 5px;
                border: 1px solid #ddd;
                margin-top: 15px;
                resize: vertical;
            }
            .btn-submit-review {
                background: var(--primary);
                color: white;
                padding: 10px 20px;
                border: none;
                border-radius: 8px;
                font-weight: bold;
                cursor: pointer;
                margin-top: 20px;
                transition: background 0.3s;
            }
            .btn-submit-review:hover {
                background: #7a1d1e;
            }
            .review-message {
                margin-top: 15px;
                color: #9e2a2b;
                font-weight: bold;
            }
            /* --- FIN ESTILOS DEL MODAL --- */
        </style>
    </head>
    <body>

        <div class="container">
            <h1>¡Orden Confirmada! 🍰</h1>
            <p style='font-size: 1.2rem; margin: 20px 0;'>Tu código de pedido es: <strong><?php echo htmlspecialchars($codigo_pedido); ?></strong></p>
            <p>Hemos agendado la entrega para el: <b><?php echo htmlspecialchars($fecha_entrega_formateada); ?></b></p>
            <a href='index.php' class='btn-volver'>Volver a la tienda</a>
        </div>

        <?php if ($mostrar_modal): ?>
            <div id="reviewModal" class="modal-overlay">
                <div class="modal-content">
                    <span class="modal-close" onclick="closeModal()">×</span>

                    <h2 class="modal-title">¡Dejanos tu opinión! ✍️</h2>
                    <p>Tu reseña sobre: <b><?php echo htmlspecialchars($nombre_producto_reseña); ?></b> nos ayuda a seguir mejorando.</p>

                    <form id="reviewForm" action="guardar_reseña.php" method="POST">
                        <input type="hidden" name="producto_id" value="<?php echo htmlspecialchars($producto_id_a_reseñar); ?>">
                        <input type="hidden" name="user_name" value="<?php echo htmlspecialchars($user_name); ?>">
                        <input type="hidden" id="starRating" name="calificacion" value="0" required>

                        <label>¿Qué tal te pareció?</label>

                        <div class="rating-stars">
                            <input type="radio" id="star5" name="star" value="5" onclick="setRating(5)">
                            <label for="star5" title="5 estrellas">★</label>
                            <input type="radio" id="star4" name="star" value="4" onclick="setRating(4)">
                            <label for="star4" title="4 estrellas">★</label>
                            <input type="radio" id="star3" name="star" value="3" onclick="setRating(3)">
                            <label for="star3" title="3 estrellas">★</label>
                            <input type="radio" id="star2" name="star" value="2" onclick="setRating(2)">
                            <label for="star2" title="2 estrellas">★</label>
                            <input type="radio" id="star1" name="star" value="1" onclick="setRating(1)">
                            <label for="star1" title="1 estrella">★</label>
                        </div>

                        <textarea name="comentario" placeholder="Escribe aquí tu experiencia con el pedido..." required></textarea>

                        <p class="review-message">Tu reseña será visible una vez que sea aprobada.</p>

                        <button type="submit" class="btn-submit-review">Enviar Reseña</button>
                    </form>

                    <small style="display: block; margin-top: 10px;">
                        <a href="javascript:void(0)" onclick="closeModal()">Saltar por ahora</a>
                    </small>
                </div>
            </div>
        <?php endif; ?>
        <script>
            const modal = document.getElementById('reviewModal');
            const ratingInput = document.getElementById('starRating');

            function openModal() {
                if (modal) {
                    // Un pequeño retraso para que el usuario lea la confirmación
                    setTimeout(() => {
                        modal.classList.add('active');
                    }, 1500);
                }
            }

            function closeModal() {
                if (modal) {
                    modal.classList.remove('active');
                }
            }

            function setRating(value) {
                ratingInput.value = value;
            }

            // Llamar a la función al cargar la página
            window.onload = openModal;
        </script>
    </body>
</html>