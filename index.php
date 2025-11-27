<?php
session_start();
// Asumiré que db.php está en la raíz:
require 'config/db.php';

// --- LÓGICA PHP INICIO ---
// TRAER LOS 3 ÚLTIMOS PASTELES DEL HORNO (DB)
try {
    $stmt = $pdo->query("SELECT * FROM productos WHERE stock > 0 ORDER BY id DESC LIMIT 3");
    $pasteles_frescos = $stmt->fetchAll();
} catch (PDOException $e) {
    $pasteles_frescos = [];
}

// Lógica para obtener TODAS las reseñas aprobadas
try {
    // CORRECCIÓN: Se elimina LIMIT 3 para que el carrusel pueda acceder a todas las reseñas.
    $sql_reseñas = "
        SELECT 
            t.user_name, 
            t.calificacion, 
            t.comentario,
            t.fecha_creacion,
            p.nombre AS nombre_producto
        FROM testimonios t 
        JOIN productos p ON t.producto_id = p.id 
        WHERE t.aprobado = 1 
        ORDER BY t.fecha_creacion DESC
    ";

    $stmt_reseñas = $pdo->query($sql_reseñas);
    $reseñas_aprobadas = $stmt_reseñas->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // En producción, usa error_log. Para desarrollo, puedes mostrar el error temporalmente.
    error_log("Error al cargar las reseñas en index.php: " . $e->getMessage());
    $reseñas_aprobadas = [];
}
?>

<!DOCTYPE html>
<html lang="es">

    <head>
        <?php include_once 'includes/head.php'; ?>
    </head>

    <body>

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

        <header class="hero">
            <h1>El placer hecho postre</h1>
            <p>Ingredientes seleccionados, recetas tradicionales y un toque de amor en cada bocado.</p>
            <a href="#catalogo" class="btn-hero">Ver Delicias</a>
        </header>

        <section class="section" id="catalogo">
            <h2 class="section-title">Recién salidos del horno</h2>
            <p class="section-subtitle">Nuestras últimas creaciones listas para ti</p>

            <div class="products-grid">

                <?php if (count($pasteles_frescos) > 0): ?>
                    <?php foreach ($pasteles_frescos as $pastel): ?>
                        <article class="product-card">
                            <img src="uploads/<?php echo htmlspecialchars($pastel['imagen_principal']); ?>"
                                 alt="<?php echo htmlspecialchars($pastel['nombre']); ?>"
                                 class="card-img-top"
                                 onerror="this.src='https://via.placeholder.com/300x250?text=Sin+Foto'">
                            <div class="card-body">
                                <span class="card-price">$<?php echo number_format($pastel['precio'], 2); ?></span>
                                <span class="card-cat">DELICIA</span>

                                <h3 class="card-title"><?php echo htmlspecialchars($pastel['nombre']); ?></h3>

                                <p class="card-desc">
                                    <?php echo htmlspecialchars($pastel['descripcion_corta']); ?>
                                </p>

                                <a href="producto.php?id=<?php echo $pastel['id']; ?>" class="btn-card">
                                    Antojarse
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 50px; background: white; border-radius: 15px;">
                        <h3>🍽️ El menú se está cocinando...</h3>
                        <p>Aún no hemos subido productos al escaparate. ¡Vuelve pronto!</p>
                    </div>
                <?php endif; ?>

            </div>

            <div style="margin-top: 50px;">
                <a href="menu.php" style="color: var(--primary); text-decoration: underline; font-weight: bold;">Ver todo el menú &rarr;</a>
            </div>
        </section>

        <section class="testimonials-section">
            <h2 style="font-family: 'Playfair Display', serif;">Lo que dicen nuestros clientes</h2>
            <p style="margin-bottom: 40px;">Miles de personas confían en nuestro sabor artesanal</p>

            <div id="reseñas-carrusel-container" style="
                 position: relative;
                 max-width: 1100px; /* Incrementamos el ancho total del contenedor */
                 margin: 0 auto;
                 overflow: hidden;
                 padding: 0 60px; /* Aumentamos el padding para más espacio lateral */
                 box-sizing: border-box;
                 ">

                <div id="reseñas-carrusel-track" style="
                     display: flex;
                     transition: transform 0.3s ease-in-out;
                     ">
                         <?php if (count($reseñas_aprobadas) > 0): ?>
                             <?php foreach ($reseñas_aprobadas as $r): ?>

                            <div class="card-testimonial reseña-slide" style="
                                 background: white;
                                 padding: 25px;
                                 border-radius: 12px;
                                 box-shadow: 0 4px 15px rgba(0,0,0,0.05);
                                 min-width: 320px; /* Ancho fijo para cada slide */
                                 margin-right: 20px; /* Espacio entre tarjetas */
                                 text-align: left;
                                 flex-shrink: 0; /* Evita que las tarjetas se redimensionen */
                                 ">

                                <div style="margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                                    <p style="font-weight: bold; color: var(--text); font-size: 1.1rem; margin-bottom: 3px;">
                                        <?php echo htmlspecialchars($r['user_name']); ?>
                                    </p>
                                    <p style="font-size: 0.8rem; color: #888;">
                                        <?php
                                        // Muestra la fecha formateada
                                        $fecha_mostrar = date('d M, Y', strtotime($r['fecha_creacion']));
                                        echo $fecha_mostrar;
                                        ?>
                                    </p>
                                </div>

                                <div style="color: #e09f3e; font-size: 1.2rem; margin-bottom: 15px;">
                                    <?php
                                    // Muestra las estrellas
                                    $stars = $r['calificacion'];
                                    echo str_repeat('★', $stars);
                                    echo str_repeat('☆', 5 - $stars);
                                    ?>
                                </div>

                                <p style="font-size: 0.95rem; line-height: 1.5; color: #333; min-height: 50px;">
                                    "<?php
                                    // Muestra el comentario truncado
                                    $comentario_truncado = htmlspecialchars(substr($r['comentario'], 0, 150));
                                    echo $comentario_truncado;
                                    if (strlen($r['comentario']) > 150) {
                                        echo '...';
                                    }
                                    ?>"
                                </p>

                                <hr style="border: none; border-top: 1px dashed #f0f0f0; margin: 20px 0;">

                                <p style="font-size: 0.85rem; color: #9e2a2b; font-weight: 500;">
                                    Reseña sobre: 
                                    <span style="font-style: italic;"><?php echo htmlspecialchars($r['nombre_producto']); ?></span>
                                </p>
                            </div>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <p style="color: #888; padding: 30px; font-style: italic; width: 100%; text-align: center;">Aún no tenemos reseñas públicas, ¡sé el primero en opinar!</p>
                    <?php endif; ?>

                </div>

                <button id="prevBtn" style="position: absolute; top: 50%; left: 10px; transform: translateY(-50%); background: white; border: 1px solid #ccc; padding: 10px; cursor: pointer; border-radius: 50%; box-shadow: 0 2px 5px rgba(0,0,0,0.1); font-size: 1.5rem; line-height: 1; z-index: 10;">
                    &#10094;
                </button>
                <button id="nextBtn" style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); background: white; border: 1px solid #ccc; padding: 10px; cursor: pointer; border-radius: 50%; box-shadow: 0 2px 5px rgba(0,0,0,0.1); font-size: 1.5rem; line-height: 1; z-index: 10;">
                    &#10095;
                </button>

            </div>
        </section>
        <br><br><br>
        <section class="history-section">
            <div class="history-content">

                <div class="history-image-container">
                    <img src="uploads/historia.jpg" 
                         alt="Andrea y Ximena, las fundadoras de Exquisita" 
                         class="history-image"
                         onerror="this.src='https://via.placeholder.com/500x400?text=Nuestra+Historia'">
                </div>

                <div class="history-text">
                    <p style="text-transform: uppercase; font-weight: bold; font-size: 0.9rem; color: #e09f3e;">Te Contamos</p>
                    <h3 class="history-title">Nuestra Historia</h3>

                    <p>
                        Este soy yo, Pepito; un hombre emprendedor lleno de pasión y muchos sueños.
                    </p>
                    <p>
                        Pastelería Exquisita me ha enseñado que si tienes pasión por algo y vas por ello con trabajo duro, constancia y muchas ganas lo puedes lograr.
                    </p>
                    <p>
                        Queremos ser parte de los momentos más especiales de tu vida y ayudarte a transmitir emociones con el regalo perfecto.
                    </p>
                    <a href="nosotros.php" class="btn-conoce-mas">Conoce Más</a>
                </div>
            </div>
        </section>
        <br>
        <footer>
            <?php include_once 'includes/footer.php'; ?>
        </footer>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const track = document.getElementById('reseñas-carrusel-track');
                const slides = document.querySelectorAll('.reseña-slide');
                const prevBtn = document.getElementById('prevBtn');
                const nextBtn = document.getElementById('nextBtn');

                // Ancho de una tarjeta + su margin (320px + 20px) = 340px
                const slideWidth = 340;

                // Número de slides visibles (3)
                const slidesToShow = 3;

                let currentSlide = 0;
                const totalSlides = slides.length;

                // Si hay 3 o menos reseñas, no se necesita carrusel ni flechas
                if (totalSlides <= slidesToShow) {
                    prevBtn.style.display = 'none';
                    nextBtn.style.display = 'none';
                    return;
                }

                // La última posición válida a la que podemos desplazar (para que se vean 3 completas)
                const maxSlide = totalSlides - slidesToShow;

                // Función para mover el carrusel
                function updateCarousel() {
                    // Desplaza basado en el índice de la tarjeta que debe ir primero
                    const offset = -currentSlide * slideWidth;
                    track.style.transform = `translateX(${offset}px)`;

                    // Habilitar/deshabilitar flechas
                    prevBtn.disabled = (currentSlide === 0);
                    nextBtn.disabled = (currentSlide >= maxSlide); // Usamos maxSlide aquí

                    // Estilos visuales para las flechas
                    prevBtn.style.opacity = currentSlide === 0 ? 0.5 : 1;
                    nextBtn.style.opacity = currentSlide >= maxSlide ? 0.5 : 1;
                }

                // Navegación a la derecha
                nextBtn.addEventListener('click', () => {
                    if (currentSlide < maxSlide) { // Condición mejorada
                        currentSlide++;
                        updateCarousel();
                    }
                });

                // Navegación a la izquierda
                prevBtn.addEventListener('click', () => {
                    if (currentSlide > 0) {
                        currentSlide--;
                        updateCarousel();
                    }
                });

                // Inicializar el carrusel
                updateCarousel();
            });
        </script>

    </body>

</html>