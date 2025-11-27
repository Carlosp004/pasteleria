<?php
session_start();
// Aunque no interactúa con la DB, mantenemos la inclusión para consistencia
// Asumimos que la ruta es correcta:
require 'config/db.php';

// --- VERIFICACIÓN DE SESIÓN CLARA (MEJORA) ---
// Centralizamos la lógica de sesión en variables booleanas y de datos,
// replicando el estado de $_SESSION para la navegación.
$is_logged_in = isset($_SESSION['user_id']);
$user_role = $is_logged_in ? ($_SESSION['user_role'] ?? null) : null;
$user_name = $is_logged_in ? ($_SESSION['user_name'] ?? '') : '';
// --------------------------------------------
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <!-- Asumiendo que 'includes/headmenu.php' incluye el CSS base -->
        <?php include_once 'includes/headmenu.php'; ?>

        <title>Nuestra Historia | Exquisita Repostería Artesanal</title>

        <!-- Estilos específicos para la página Nosotros -->
        <style>
            /* Heredando estilos del header de 'menu.php' */
            .nosotros-header {

                background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('uploads/fondo.jpg');
                background-size: cover;
                background-position: center;
                color: white;
                padding: 100px 20px 80px;
                text-align: center;
                margin-bottom: 40px;
                box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            }
            .nosotros-header h1 {
                font-family: 'Playfair Display', serif;
                font-size: 3.5rem;
                margin-bottom: 10px;
            }
            .nosotros-header p {
                font-size: 1.2rem;
            }

            /* Estilos de Contenido Principal */
            .nosotros-container {
                max-width: 1000px;
                margin: 0 auto;
                padding: 0 20px 80px;
            }

            /* Sección Misión/Visión */
            .vision-mission-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 40px;
                margin-bottom: 60px;
            }
            .vision-card {
                background: #fff8f0; /* Fondo crema muy claro */
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.05);
                border-top: 5px solid var(--primary, #9e2a2b);
            }
            .vision-card h3 {
                font-family: 'Playfair Display', serif;
                color: var(--text, #333);
                margin-top: 0;
            }

            /* Historia Detallada */
            .history-detail {
                display: flex;
                flex-direction: column;
                gap: 60px;
            }

            .story-segment {
                display: flex;
                align-items: center;
                gap: 40px;
                background: white;
                padding: 30px;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            }
            .story-segment:nth-child(even) {
                flex-direction: row-reverse; /* Alternar el orden para un diseño dinámico */
            }

            .story-image {
                flex: 1;
                min-width: 250px;
            }
            .story-image img {
                width: 100%;
                height: 300px;
                object-fit: cover;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            }
            .story-text {
                flex: 2;
            }
            .story-text h4 {
                color: var(--primary, #9e2a2b);
                font-family: 'Playfair Display', serif;
                font-size: 2rem;
                margin-top: 0;
            }

            @media (max-width: 768px) {
                .story-segment, .story-segment:nth-child(even) {
                    flex-direction: column;
                    text-align: center;
                }
            }
        </style>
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

        <!-- HEADER TIPO MENÚ -->
        <header class="nosotros-header">
            <h1>Quiénes Somos</h1>
            <p>La pasión y la tradición detrás de cada dulce</p>
        </header>

        <!-- CONTENIDO PRINCIPAL DE LA HISTORIA -->
        <main class="nosotros-container">

            <!-- Misión y Visión -->
            <section class="vision-mission-grid">
                <div class="vision-card">
                    <h3 style="color: #e09f3e;">Nuestra Misión</h3>
                    <p>Ser la pastelería artesanal preferida, ofreciendo productos de la más alta calidad y un servicio que convierte cada compra en una celebración.</p>
                </div>
                <div class="vision-card">
                    <h3 style="color: #e09f3e;">Nuestra Visión</h3>
                    <p>Expandir el sabor artesanal de Exquisita a cada rincón de Lima, manteniendo siempre la esencia y el amor por lo hecho a mano que nos define.</p>
                </div>
                <div class="vision-card">
                    <h3 style="color: #e09f3e;">Nuestros Valores</h3>
                    <p>Pasión por el detalle, frescura en los ingredientes, tradición en las recetas y compromiso total con la satisfacción del cliente.</p>
                </div>
            </section>

            <!-- Historia Detallada (Storytelling) -->
            <h2 style="text-align: center; font-family: 'Playfair Display', serif; font-size: 3rem; margin-bottom: 50px;">El Viaje de Exquisita</h2>

            <section class="history-detail">

                <!-- Segmento 1: El Inicio (Andrea y Ximena) -->
                <div class="story-segment">
                    <div class="story-image">
                        <!-- Imagen de la cocina o de las fundadoras -->
                        <img src="uploads/sabordeunsueño.jpeg" 
                             alt="Andrea y Ximena en la cocina">
                    </div>
                    <div class="story-text">
                        <h4>El Sabor de un Sueño</h4>
                        <p>
                            Todo comenzó hace cinco años en una pequeña cocina en Miraflores. Andrea, con su obsesión por la perfección en la bollería, y Ximena, la maestra de los postres peruanos tradicionales, unieron sus talentos. Ambas querían demostrar que la pastelería podía ser un arte que conectara emociones.
                        </p>
                        <p>
                            "Exquisita" nació de esa pasión compartida y de la promesa de usar solo ingredientes frescos y locales, sin atajos ni conservantes.
                        </p>
                    </div>
                </div>

                <!-- Segmento 2: El Crecimiento (El primer local) -->
                <div class="story-segment">
                    <div class="story-image">
                        <!-- Imagen del primer local o un pastel icónico -->
                        <img src="uploads/apertura.jpg" 
                             alt="Interior del primer local de Exquisita">
                    </div>
                    <div class="story-text">
                        <h4>La Apertura y el Éxito Local</h4>
                        <p>
                            Nuestro primer Taller de Postres se abrió gracias al apoyo de nuestra familia y a la increíble respuesta de la comunidad. Rápidamente, productos como la 'Torta de Moka Clásica' y el 'Bollería Fina' se convirtieron en favoritos, atrayendo a clientes de toda la ciudad.
                        </p>
                        <p>
                            Cada pastel que sale de nuestro horno lleva el sello de la tradición y la innovación. Este es el resultado de noches enteras probando y mejorando nuestras recetas.
                        </p>
                    </div>
                </div>

                <!-- Segmento 3: Mirando al futuro (Expansión) -->
                <div class="story-segment">
                    <div class="story-image">
                        <!-- Imagen de equipos modernos o de un cliente satisfecho -->
                        <img src="uploads/equipo.jpg" 
                             alt="Equipo de Exquisita trabajando con alegría">
                    </div>
                    <div class="story-text">
                        <h4>Un Equipo que Inspira</h4>
                        <p>
                            Hoy, Exquisita es más que una pastelería; somos un equipo de tres programadores (¡contándote a ti!) y diez artesanos dedicados a crear momentos dulces. Nos enorgullece ser parte de tus cumpleaños, aniversarios y celebraciones diarias.
                        </p>
                        <p>
                            Te invitamos a visitarnos, conocernos y disfrutar de la experiencia completa de un postre hecho con el corazón. ¡Gracias por ser parte de nuestra historia!
                        </p>
                    </div>
                </div>

            </section>

        </main>

        <!-- FOOTER (Tomado de 'menu.php') -->
        <footer>
            <?php include_once 'includes/footer.php'; ?>
        </footer>
    </body>
</html>