<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta | Pastelería Exquisita</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* --- ESTILOS BASE (Red Velvet) --- */
        :root {
            --primary: #9e2a2b; --primary-dark: #540b0e; --primary-light: #e09f3e;
            --error: #d62828; --success: #386641; --text: #3e2723; --bg: #fff8f0;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #fff3b0 0%, #ffdac1 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center; padding: 20px;
        }
        .register-card {
            background: rgba(255, 255, 255, 0.95); border-radius: 24px; padding: 40px;
            width: 100%; max-width: 500px; box-shadow: 0 25px 50px -12px rgba(62, 39, 35, 0.25);
        }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { font-family: 'Playfair Display', serif; color: var(--primary); font-size: 2rem; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--text); font-size: 0.9rem; }
        input {
            width: 100%; padding: 12px 15px; border: 2px solid #ebd6c7; border-radius: 12px;
            font-size: 15px; transition: 0.3s; background: white;
        }
        input:focus { outline: none; border-color: var(--primary-light); box-shadow: 0 0 0 4px rgba(224, 159, 62, 0.1); }
        
        /* --- BOTÓN Y ANIMACIONES --- */
        .btn {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white; border: none; border-radius: 12px;
            font-size: 16px; font-weight: bold; cursor: pointer;
            transition: 0.3s; margin-top: 10px; overflow: hidden;
            display: flex; justify-content: center; align-items: center;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(158, 42, 43, 0.4); }
        .btn:disabled { opacity: 0.8; cursor: not-allowed; }

        /* Estado de Éxito del Botón */
        .btn.success {
            background: var(--success) !important; /* Verde éxito */
            pointer-events: none;
        }

        /* Spinner de Carga */
        .spinner {
            width: 20px; height: 20px; border: 3px solid rgba(255,255,255,0.3);
            border-top-color: white; border-radius: 50%;
            animation: spin 0.8s linear infinite;
            display: none;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Check Animado (SVG) */
        .checkmark {
            width: 24px; height: 24px; border-radius: 50%;
            display: block; stroke-width: 3; stroke: #fff; stroke-miterlimit: 10;
            box-shadow: inset 0px 0px 0px var(--success);
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
        }
        .checkmark__circle { stroke-dasharray: 166; stroke-dashoffset: 166; stroke-width: 2; stroke-miterlimit: 10; stroke: #fff; fill: none; animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards; }
        .checkmark__check { transform-origin: 50% 50%; stroke-dasharray: 48; stroke-dashoffset: 48; animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards; }
        
        @keyframes stroke { 100% { stroke-dashoffset: 0; } }
        @keyframes scale { 0%, 100% { transform: none; } 50% { transform: scale3d(1.1, 1.1, 1); } }
        @keyframes fill { 100% { box-shadow: inset 0px 0px 0px 30px var(--success); } }

        /* Caja de error */
        .error-msg {
            color: var(--error); font-size: 0.9rem; text-align: center;
            margin-bottom: 15px; display: none; padding: 10px;
            background: #ffebee; border-radius: 8px; border: 1px solid #ffcdd2;
        }
        
        .footer-link { text-align: center; margin-top: 20px; font-size: 0.9rem; }
        .footer-link a { color: var(--primary); text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <div class="register-card">
        <div class="header">
            <h1>Únete al Club Dulce</h1>
            <p>Crea tu cuenta para realizar pedidos</p>
        </div>

        <div id="errorBox" class="error-msg"></div>

        <form id="registerForm" action="auth_registro.php" method="POST">
            
            <div class="form-group">
                <label>Nombre Completo</label>
                <input type="text" name="nombre" placeholder="Ej: María Pérez" required>
            </div>

            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="email" placeholder="tu@email.com" required>
            </div>

            <div class="form-group">
                <label>Teléfono (Para delivery)</label>
                <input type="tel" name="telefono" placeholder="Ej: 999 999 999">
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="Mínimo 6 caracteres" required>
            </div>

            <div class="form-group">
                <label>Confirmar Contraseña</label>
                <input type="password" name="confirm_password" placeholder="Repite tu contraseña" required>
            </div>

            <button type="submit" class="btn" id="submitBtn">
                <span class="btn-text">Registrarme</span>
                <div class="spinner"></div>
            </button>

            <div class="footer-link">
                ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
            </div>
        </form>
    </div>

    <script src="js/registro.js"></script>
</body>
</html>