
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nuestro Menú | Pastelería Exquisita</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🧁</text></svg>">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<style>
    /* --- TEMA RED VELVET --- */
    :root {
        --primary: #9e2a2b;
        --primary-dark: #540b0e;
        --accent: #e09f3e;
        --bg: #fff8f0;
        --text: #3e2723;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    html {
        scroll-behavior: smooth;
    }
    body {
        font-family: 'Lato', sans-serif;
        background-color: var(--bg);
        color: var(--text);
    }

    /* Navbar Reutilizado */
    .navbar {
        background: white;
        padding: 15px 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        position: sticky;
        top: 0;
        z-index: 1000;
    }
    .logo {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--primary);
        text-decoration: none;
    }
    .nav-links {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .nav-links a {
        text-decoration: none;
        color: var(--text);
        font-weight: 600;
        transition: 0.3s;
    }
    .nav-links a:hover {
        color: var(--primary);
    }

    /* Chip de usuario (copiado del index para mantener estilo) */
    .user-chip {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 5px 15px;
        background: #fff3e0;
        border-radius: 20px;
        color: var(--primary);
        font-size: 0.9rem;
    }
    .btn-cocina {
        background: #333;
        color: white !important;
        padding: 8px 15px;
        border-radius: 20px;
    }

    /* --- ENCABEZADO DEL MENÚ --- */
    .menu-header {
        text-align: center;
        padding: 60px 20px 40px;
        background: linear-gradient(rgba(255,248,240,0.9), rgba(255,248,240,1)), url('https://www.transparenttextures.com/patterns/cubes.png');
    }
    .menu-header h1 {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        color: var(--primary);
        margin-bottom: 10px;
    }
    .menu-header p {
        color: #888;
        font-size: 1.1rem;
    }

    /* --- FILTROS DE CATEGORÍA --- */
    .filters {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 50px;
        padding: 0 20px;
    }

    .filter-btn {
        text-decoration: none;
        padding: 10px 25px;
        border-radius: 30px;
        border: 2px solid var(--primary);
        color: var(--primary);
        font-weight: bold;
        transition: all 0.3s;
    }

    .filter-btn:hover, .filter-btn.active {
        background-color: var(--primary);
        color: white;
        box-shadow: 0 5px 15px rgba(158, 42, 43, 0.3);
        transform: translateY(-2px);
    }

    /* --- GRID DE PRODUCTOS --- */
    .menu-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px 80px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 40px;
    }

    .product-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        transition: 0.3s;
        position: relative;
        border: 1px solid rgba(0,0,0,0.02);
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    .img-container {
        position: relative;
        height: 250px;
        overflow: hidden;
    }

    .card-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.5s;
    }

    .product-card:hover .card-img {
        transform: scale(1.05);
    }

    /* Etiqueta de Agotado */
    .badge-out {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 5px 12px;
        border-radius: 5px;
        font-size: 0.8rem;
        font-weight: bold;
        backdrop-filter: blur(4px);
    }

    .card-body {
        padding: 25px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .card-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.3rem;
        margin-bottom: 10px;
        color: var(--primary-dark);
        text-decoration: none;
    }

    .card-desc {
        font-size: 0.9rem;
        color: #777;
        margin-bottom: 20px;
        line-height: 1.5;
        flex-grow: 1;
    }

    .card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #eee;
        padding-top: 20px;
        margin-top: auto;
    }

    .price {
        font-size: 1.2rem;
        font-weight: bold;
        color: var(--accent);
    }

    .btn-add {
        background-color: var(--primary);
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 1.2rem;
        transition: 0.3s;
    }
    .btn-add:hover {
        background-color: var(--primary-dark);
        transform: scale(1.1);
    }

    /* Estilos para estado Agotado en la tarjeta entera */
    .product-card.out-of-stock {
        opacity: 0.7;
    }
    .product-card.out-of-stock .card-img {
        filter: grayscale(100%);
    }
    .product-card.out-of-stock .btn-add {
        background-color: #ccc;
        pointer-events: none;
    }

    /* --- FOOTER --- */
    footer {
        background: var(--primary-dark);
        color: white;
        padding: 50px 5%;
        text-align: center;
        margin-top: 50px;
    }

</style>
