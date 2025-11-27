document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('registerForm');
    const btn = document.getElementById('submitBtn');
    const btnText = btn.querySelector('.btn-text');
    const spinner = btn.querySelector('.spinner');
    const errorBox = document.getElementById('errorBox');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        // Limpiar estado anterior
        errorBox.style.display = 'none';
        errorBox.textContent = '';
        
        // 1. ANIMACIÓN DE CARGA
        btn.disabled = true;
        btnText.style.display = 'none';
        spinner.style.display = 'block';

        const formData = new FormData(form);

        try {
            const response = await fetch('auth_registro.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            if (data.success) {
                // 2. ANIMACIÓN DE ÉXITO (CHECK LINDO) ✅
                spinner.style.display = 'none';
                btn.classList.add('success'); // Cambia a verde
                
                // Insertamos el SVG del check animado dentro del botón
                btn.innerHTML = `
                    <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                        <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                        <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                    </svg>
                    <span style="margin-left:10px; color:white;">¡Cuenta Creada!</span>
                `;

                // 3. ESPERAR Y REDIRIGIR
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 2000); // 2 segundos para disfrutar la animación

            } else {
                // ERROR
                throw new Error(data.message);
            }

        } catch (error) {
            // Restaurar botón
            btn.disabled = false;
            btnText.style.display = 'block';
            spinner.style.display = 'none';
            
            // Mostrar error
            errorBox.textContent = error.message || 'Ocurrió un error inesperado.';
            errorBox.style.display = 'block';
        }
    });
});