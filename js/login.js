document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('loginForm');
    const submitBtn = document.getElementById('submitBtn');
    const btnContent = document.getElementById('btnContent');
    const userField = document.getElementById('username');
    const passField = document.getElementById('password');
    
    // Elementos para mostrar/ocultar contraseña
    const togglePassword = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');
    const eyeOffIcon = document.getElementById('eyeOffIcon');

    // --- 1. Lógica de UI (Ojos y Errores) ---
    
    togglePassword.addEventListener('click', () => {
        const type = passField.type === 'password' ? 'text' : 'password';
        passField.type = type;
        eyeIcon.classList.toggle('hidden');
        eyeOffIcon.classList.toggle('hidden');
    });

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

    [userField, passField].forEach(input => {
        input.addEventListener('input', clearErrors);
    });

    // --- 2. Lógica de Envío (El corazón del proceso) ---

    form.addEventListener('submit', async (e) => {
        e.preventDefault(); // Evitamos que el form recargue la página
        clearErrors();

        // Validación Frontend rápida
        let isValid = true;
        if (!userField.value) { showError(userField, 'El usuario es requerido'); isValid = false; }
        if (!passField.value) { showError(passField, 'La contraseña es requerida'); isValid = false; }
        if (!isValid) return;

        // ACTIVAMOS LA ANIMACIÓN DE CARGA
        submitBtn.disabled = true;
        submitBtn.classList.add('btn--loading');
        const originalContent = btnContent.innerHTML;
        btnContent.innerHTML = '<div class="btn__spinner"></div><span>Verificando receta...</span>';

        // Preparamos los datos
        const formData = new FormData(form);

        try {
            // AQUÍ ESTÁ EL CAMBIO: Leemos el action y method del HTML
            // Esto hace el script reutilizable
            const url = form.getAttribute('action'); 
            const method = form.getAttribute('method');

            const response = await fetch(url, {
                method: method,
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                // Login correcto: Redirigimos
                // Opcional: Pequeño delay para que el usuario vea el check verde si quisieras agregarlo
                window.location.href = data.redirect; 
            } else {
                // Error de credenciales (Usuario o Password incorrecto)
                // Mostramos el error en el campo password para que sea intuitivo
                showError(passField, data.message);
                
                // Restauramos el botón solo si hubo error (si hubo éxito, nos vamos de la página)
                submitBtn.disabled = false;
                submitBtn.classList.remove('btn--loading');
                btnContent.innerHTML = originalContent;
            }

        } catch (error) {
            console.error('Error:', error);
            showError(userField, 'Error de conexión con el servidor.');
            
            submitBtn.disabled = false;
            submitBtn.classList.remove('btn--loading');
            btnContent.innerHTML = originalContent;
        }
    });
});