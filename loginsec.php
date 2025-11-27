<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Pastelería Exquisita</title>
    <style>
        /* --- TUS ESTILOS EXQUISITOS --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --primary: #9e2a2b; /* Red Velvet */
            --primary-dark: #540b0e; 
            --primary-light: #e09f3e; /* Dorado */
            --error: #d62828;
            --success: #386641;
            --text: #3e2723; 
            --text-light: #8d6e63;
            --border: #ebd6c7;
            --bg: #fff8f0; 
            --white: #ffffff;
            --shadow: 0 20px 25px -5px rgba(84, 11, 14, 0.1), 0 10px 10px -5px rgba(84, 11, 14, 0.04);
            --shadow-lg: 0 25px 50px -12px rgba(62, 39, 35, 0.25);
        }

        body {
            font-family: 'Playfair Display', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: linear-gradient(135deg, #fff3b0 0%, #ffdac1 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(158, 42, 43, 0.05) 1px, transparent 1px);
            background-size: 40px 40px;
            animation: drift 25s linear infinite;
        }

        @keyframes drift {
            from { transform: translate(0, 0) rotate(0deg); }
            to { transform: translate(50px, 50px) rotate(5deg); }
        }

        .login-form {
            background: rgba(255, 255, 255, 0.90);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 48px;
            width: 100%;
            max-width: 440px;
            box-shadow: var(--shadow-lg);
            position: relative;
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-form__header { text-align: center; margin-bottom: 40px; }

        .login-form__logo {
            width: 70px; height: 70px;
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 20px rgba(158, 42, 43, 0.2);
        }
        .login-form__logo svg { width: 36px; height: 36px; color: white; }
        .login-form__title { font-size: 30px; font-weight: 700; color: var(--text); margin-bottom: 8px; letter-spacing: -0.5px; }
        .login-form__subtitle { font-size: 15px; color: var(--text-light); }

        .form-group { margin-bottom: 24px; position: relative; }
        .form-group__label { display: block; font-size: 14px; font-weight: 600; color: var(--text); margin-bottom: 8px; }
        .form-group__input-wrapper { position: relative; }
        
        .form-group__icon {
            position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
            color: var(--text-light); pointer-events: none;
        }

        .form-group__input {
            width: 100%; padding: 14px 16px 14px 48px;
            border: 2px solid var(--border); border-radius: 12px;
            font-size: 15px; transition: all 0.2s;
            background: var(--white); color: var(--text);
        }
        .form-group__input:focus { outline: none; border-color: var(--primary-light); box-shadow: 0 0 0 4px rgba(224, 159, 62, 0.15); }
        .form-group__input--error { border-color: var(--error); }
        
        .form-group__toggle {
            position: absolute; right: 16px; top: 50%; transform: translateY(-50%);
            background: none; border: none; color: var(--text-light); cursor: pointer; padding: 4px;
        }
        .form-group__toggle:hover { color: var(--primary); }

        .form-group__error {
            display: flex; align-items: center; gap: 6px; margin-top: 8px;
            font-size: 13px; color: var(--error);
            opacity: 0; transform: translateY(-5px); transition: all 0.2s;
        }
        .form-group__error--visible { opacity: 1; transform: translateY(0); }

        .login-form__options { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        
        .checkbox { display: flex; align-items: center; cursor: pointer; }
        .checkbox__input { width: 18px; height: 18px; margin-right: 8px; accent-color: var(--primary); }
        .checkbox__label { font-size: 14px; color: var(--text); }
        
        .login-form__link { font-size: 14px; color: var(--primary); text-decoration: none; font-weight: 600; }
        .login-form__link:hover { color: var(--primary-dark); text-decoration: underline; }

        .btn {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white; border: none; border-radius: 12px;
            font-size: 16px; font-weight: 600; cursor: pointer;
            transition: all 0.3s; position: relative; overflow: hidden;
            box-shadow: 0 4px 15px rgba(158, 42, 43, 0.3);
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 6px 25px rgba(158, 42, 43, 0.4); }
        .btn:disabled, .btn--loading { opacity: 0.8; cursor: not-allowed; }
        
        .btn__spinner {
            width: 18px; height: 18px; border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white; border-radius: 50%; animation: spin 0.6s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        
        .btn__content { display: flex; justify-content: center; align-items: center; gap: 8px; }
        .hidden { display: none; }

        .login-form__footer { margin-top: 32px; text-align: center; padding-top: 24px; border-top: 1px solid var(--border); }
        .login-form__footer-text { font-size: 14px; color: var(--text-light); margin-bottom: 4px; }

        @media (max-width: 480px) {
            .login-form { padding: 32px 24px; }
            .login-form__options { flex-direction: column; gap: 12px; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <form class="login-form" id="loginForm" novalidate>
        <div class="login-form__header">
            <div class="login-form__logo">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <h1 class="login-form__title">Dulce Bienvenida</h1>
            <p class="login-form__subtitle">Ingresa al sistema de gestión</p>
        </div>

        <div class="form-group">
            <label for="username" class="form-group__label">Usuario</label>
            <div class="form-group__input-wrapper">
                <svg class="form-group__icon" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <input type="email" id="username" name="username" class="form-group__input" placeholder="admin@pasteleria.com" required>
            </div>
            <div class="form-group__error" id="username-error">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                <span id="username-error-text"></span>
            </div>
        </div>

        <div class="form-group">
            <label for="password" class="form-group__label">Contraseña</label>
            <div class="form-group__input-wrapper">
                <svg class="form-group__icon" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                <input type="password" id="password" name="password" class="form-group__input" placeholder="••••••••" required>
                <button type="button" class="form-group__toggle" id="togglePassword">
                    <svg id="eyeIcon" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    <svg id="eyeOffIcon" class="hidden" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                </button>
            </div>
            <div class="form-group__error" id="password-error">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                <span id="password-error-text"></span>
            </div>
        </div>

        <div class="login-form__options">
            <label class="checkbox">
                <input type="checkbox" class="checkbox__input" id="remember">
                <span class="checkbox__label">Recordarme</span>
            </label>
            <a href="#" class="login-form__link">¿Olvidaste tu contraseña?</a>
        </div>

        <button type="submit" class="btn" id="submitBtn">
            <span class="btn__content" id="btnContent">Ingresar al Horno</span>
        </button>

        <div class="login-form__footer">
            <p class="login-form__footer-text">¿Nuevo en el equipo?</p>
            <a href="#" class="login-form__link">Registrar nueva sucursal</a>
        </div>
    </form>

    <script>
        // --- LÓGICA DE LOGIN REAL --- //
        const form = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnContent = document.getElementById('btnContent');
        const userField = document.getElementById('username');
        const passField = document.getElementById('password');

        // 1. Mostrar/Ocultar Password
        document.getElementById('togglePassword').addEventListener('click', () => {
            const type = passField.type === 'password' ? 'text' : 'password';
            passField.type = type;
            document.getElementById('eyeIcon').classList.toggle('hidden');
            document.getElementById('eyeOffIcon').classList.toggle('hidden');
        });

        // 2. Funciones de Error UI
        const showError = (input, message) => {
            const errorDiv = document.getElementById(input.id + '-error');
            const errorText = document.getElementById(input.id + '-error-text');
            input.classList.add('form-group__input--error');
            errorDiv.classList.add('form-group__error--visible');
            errorText.textContent = message;
        };

        const clearErrors = () => {
            document.querySelectorAll('.form-group__input').forEach(i => i.classList.remove('form-group__input--error'));
            document.querySelectorAll('.form-group__error').forEach(e => e.classList.remove('form-group__error--visible'));
        };

        // 3. Enviar Formulario (AJAX/Fetch)
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            clearErrors();

            // Validación básica frontend
            if (!userField.value) return showError(userField, 'El usuario es requerido');
            if (!passField.value) return showError(passField, 'La contraseña es requerida');

            // Estado de carga
            submitBtn.disabled = true;
            submitBtn.classList.add('btn--loading');
            const originalContent = btnContent.innerHTML;
            btnContent.innerHTML = '<div class="btn__spinner"></div><span>Verificando receta...</span>';

            // Preparar datos
            const formData = new FormData();
            formData.append('username', userField.value);
            formData.append('password', passField.value);

            try {
                // Petición al Backend
                const response = await fetch('auth_login.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    // Login Exitoso
                    window.location.href = data.redirect; 
                } else {
                    // Error de credenciales
                    showError(passField, data.message); // Mostramos el error en el campo password
                }

            } catch (error) {
                showError(userField, 'Error de conexión con el servidor.');
                console.error(error);
            } finally {
                // Restaurar botón
                submitBtn.disabled = false;
                submitBtn.classList.remove('btn--loading');
                btnContent.innerHTML = originalContent;
            }
        });

        // Limpiar errores al escribir
        [userField, passField].forEach(input => {
            input.addEventListener('input', clearErrors);
        });
    </script>
</body>
</html>