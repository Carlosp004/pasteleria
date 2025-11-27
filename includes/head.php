
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pastelería Exquisita | El Placer Hecho Postre</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

<style>
    /* --- PALETA EXQUISITA --- */
    :root {
        --primary: #9e2a2b;
        /* Vino */
        --primary-dark: #540b0e;
        --accent: #e09f3e;
        /* Dorado */
        --bg-cream: #fff8f0;
        /* Crema */
        --text: #3e2723;
        /* Café */
        --white: #ffffff;
    }

    /* ¡AQUÍ ESTÁ EL TRUCO! Agrega este bloque html */
    html {
        scroll-behavior: smooth;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Lato', sans-serif;
        background-color: var(--bg-cream);
        color: var(--text);
        line-height: 1.6;
    }

    h1,
    h2,
    h3 {
        font-family: 'Playfair Display', serif;
    }

    /* --- NAVBAR --- */
    .navbar {
        background: rgba(255, 255, 255, 0.95);
        padding: 15px 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        backdrop-filter: blur(5px);
    }

    .logo {
        font-family: 'Playfair Display', serif;
        font-size: 24px;
        font-weight: 700;
        color: var(--primary);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .nav-links a {
        text-decoration: none;
        color: var(--text);
        margin-left: 30px;
        font-weight: 500;
        transition: 0.3s;
        font-size: 15px;
    }

    .nav-links a:hover {
        color: var(--primary);
    }

    .btn-login {
        border: 1px solid var(--primary);
        padding: 8px 20px;
        border-radius: 20px;
        color: var(--primary) !important;
    }

    .btn-login:hover {
        background: var(--primary);
        color: white !important;
    }

    /* --- EN TU BLOQUE <style> --- */

    .nav-links {
        display: flex;
        align-items: center;
        /* <--- ESTO ES CLAVE: Alinea todo verticalmente al centro */
        gap: 25px;
        /* Espacio uniforme entre cada elemento */
    }

    /* Estilo lindo para el botón de "Hola, Usuario" */
    .user-chip {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 20px;
        background-color: #fff3e0;
        /* Fondo crema suave */
        color: var(--primary);
        border-radius: 30px;
        text-decoration: none;
        font-weight: bold;
        border: 1px solid transparent;
        transition: 0.3s;
    }

    .user-chip:hover {
        background-color: white;
        border-color: var(--primary);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    /* Estilo discreto para el botón Salir */
    .logout-link {
        color: #d62828;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        padding: 5px 10px;
        border-radius: 8px;
        transition: 0.2s;
    }

    .logout-link:hover {
        background-color: #ffebee;
    }

    /* Botón Cocina (Admin) */
    .btn-cocina {
        background: #2d3436;
        color: white !important;
        padding: 8px 16px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: bold;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .btn-cocina:hover {
        background: black;
        transform: translateY(-2px);
    }



    /* --- HERO SECTION (PORTADA) --- */
    .hero {
        /* Truco: Gradiente sobre imagen para que el texto se lea bien */
        background: linear-gradient(rgba(62, 39, 35, 0.6), rgba(62, 39, 35, 0.4)),
            url('https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        height: 80vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        color: white;
        padding: 20px;
    }

    .hero h1 {
        font-size: 4rem;
        margin-bottom: 10px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    .hero p {
        font-size: 1.5rem;
        margin-bottom: 30px;
        font-weight: 300;
        max-width: 600px;
    }

    .btn-hero {
        background-color: var(--accent);
        color: var(--primary-dark);
        padding: 15px 40px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: bold;
        font-size: 18px;
        transition: 0.3s;
        box-shadow: 0 4px 15px rgba(224, 159, 62, 0.4);
    }

    .btn-hero:hover {
        transform: translateY(-3px);
        background-color: #f5b04d;
    }

    /* --- SECCIÓN DESTACADOS --- */
    .section {
        padding: 80px 5%;
        text-align: center;
    }

    .section-title {
        font-size: 2.5rem;
        color: var(--primary);
        margin-bottom: 10px;
    }

    .section-subtitle {
        color: #888;
        margin-bottom: 50px;
        font-style: italic;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .product-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        transition: 0.3s;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    }

    .card-img-top {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }

    .card-body {
        padding: 25px;
        text-align: left;
    }

    .card-cat {
        font-size: 12px;
        text-transform: uppercase;
        color: var(--accent);
        letter-spacing: 1px;
        font-weight: bold;
    }

    .card-title {
        font-size: 1.4rem;
        margin: 10px 0;
        color: var(--primary-dark);
    }

    .card-price {
        font-size: 1.2rem;
        color: var(--primary);
        font-weight: bold;
        float: right;
    }

    .card-desc {
        color: #666;
        font-size: 0.95rem;
        margin-bottom: 20px;
        display: -webkit-box;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .btn-card {
        display: block;
        width: 100%;
        padding: 12px;
        background: white;
        border: 2px solid var(--primary);
        color: var(--primary);
        text-align: center;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-card:hover {
        background: var(--primary);
        color: white;
    }

    /* --- FOOTER --- */
    footer {
        background: var(--primary-dark);
        color: white;
        padding: 50px 5%;
        text-align: center;
        margin-top: 50px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero h1 {
            font-size: 2.5rem;
        }

        .navbar {
            flex-direction: column;
            gap: 15px;
        }

        .nav-links a {
            margin: 0 10px;
        }
    }

    /* Estilos para la sección de Testimonios */

    .testimonials-section {
        background-color: var(--bg); /* Fondo suave */
        text-align: center;
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }

    .testimonial-card {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .testimonial-header {
        margin-bottom: 15px;
    }

    .stars .star-icon {
        font-size: 1.5rem;
        color: #ccc; /* Gris para las estrellas vacías */
        margin-right: 2px;
    }

    .stars .filled {
        color: gold; /* Color para las estrellas llenas */
    }

    .testimonial-quote {
        font-style: italic;
        color: var(--text);
        margin-bottom: 20px;
        line-height: 1.6;
    }

    .testimonial-footer {
        border-top: 1px solid #eee;
        padding-top: 15px;
    }

    .testimonial-footer strong {
        display: block;
        color: var(--primary);
        font-size: 1.1rem;
    }

    .testimonial-footer small {
        display: block;
        color: #666;
        margin-top: 3px;
        font-size: 0.85rem;
    }


    /* Estilos específicos para la sección de historia */
    .history-section {
        background: #3e2723; /* Un color oscuro para contraste */
        color: white;
        padding: 80px 0;
    }
    .history-content {
        display: flex;
        max-width: 1200px;
        margin: 0 auto;
        align-items: center;
        gap: 50px;
    }
    .history-image-container {
        flex: 1;
    }
    .history-image {
        width: 100%;
        height: auto;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        object-fit: cover;
        max-height: 450px;
    }
    .history-text {
        flex: 1;
    }
    .history-text h3 {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        margin-top: 0;
        margin-bottom: 10px;
        color: #fff8f0; /* Color claro */
    }
    .history-text p {
        line-height: 1.6;
        margin-bottom: 25px;
        color: #ccc;
    }
    .btn-conoce-mas {
        display: inline-block;
        background: var(--primary, #9e2a2b);
        color: white;
        padding: 12px 25px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: bold;
        transition: background 0.3s;
    }
    .btn-conoce-mas:hover {
        background: #7a1d1e;
    }
    @media (max-width: 900px) {
        .history-content {
            flex-direction: column;
            padding: 0 20px;
        }
        .history-text {
            text-align: center;
        }
        .history-text h3 {
            font-size: 2.5rem;
        }
    }
</style>
