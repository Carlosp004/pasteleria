// =======================================================================
// FICHERO: js/checkout.js (CÓDIGO FINAL CON CÁLCULO DE ENVÍO)
// =======================================================================

// 1. Definición de Zonas y Precios Fijos (TARIFAS DE ENVÍO)
const tarifasEnvio = {
    'zona_cercana': 8.00, // Costo para la Zona Cercana
    'zona_intermedia': 15.00, // Costo para la Zona Intermedia
    'zona_lejana': 25.00, // Costo para la Zona Lejana
};

document.addEventListener('DOMContentLoaded', () => {
    const selectTipo = document.getElementById('tipoEntrega');
    const selectZona = document.getElementById('zonaEnvio'); // NUEVO: Selector de zona

    // Escuchar cambios: Si cambia el tipo de entrega o la zona, actualizamos
    selectTipo.addEventListener('change', manejarCambios);
    selectZona.addEventListener('change', actualizarTotal); // NUEVO: Listener para la zona

    // Ejecutar al inicio
    manejarCambios();
});

function manejarCambios() {
    // Esta función coordina la actualización del formulario (visibilidad/horarios) y el total.
    actualizarFormulario();
    actualizarTotal();
}


function actualizarFormulario() {
    const tipo = document.getElementById('tipoEntrega').value;
    const divDireccion = document.getElementById('divDireccion');
    const inputDireccion = document.querySelector('input[name="direccion_envio"]');
    const selectHora = document.getElementById('horaEntrega');

    // NUEVO: Elementos de zona
    const divZonaEnvio = document.getElementById('divZonaEnvio');
    const selectZona = document.getElementById('zonaEnvio');

    // 1. Mostrar/Ocultar Dirección y ZONA
    if (tipo === 'delivery') {
        divDireccion.style.display = 'block';
        divZonaEnvio.style.display = 'block'; // Mostrar selector de zona
        inputDireccion.required = true;
        selectZona.required = true;
    } else {
        divDireccion.style.display = 'none';
        divZonaEnvio.style.display = 'none'; // Ocultar selector de zona
        inputDireccion.required = false;
        selectZona.required = false;
        inputDireccion.value = '';
        selectZona.value = ''; // Limpiamos la selección de zona al cambiar a recojo
    }

    // 2. Generar Horarios Dinámicos
    selectHora.innerHTML = "";

    // Agregar opción de placeholder (buena práctica)
    const placeholderOption = document.createElement("option");
    placeholderOption.value = "";
    placeholderOption.text = "Seleccione hora";
    placeholderOption.disabled = true;
    placeholderOption.selected = true;
    selectHora.appendChild(placeholderOption);

    if (tipo === 'pickup') {
        // Lógica TIENDA: De 9am a 8pm (20:00) - Horas exactas
        const inicio = 9;
        const fin = 20;

        for (let i = inicio; i <= fin; i++) {
            let hora = (i < 10 ? "0" : "") + i + ":00";
            let opcion = document.createElement("option");
            opcion.value = hora;
            opcion.text = hora + " hrs";
            selectHora.appendChild(opcion);
        }

    } else {
        // Lógica DELIVERY: Intervalos de 2h desde las 10am hasta las 6pm (18:00)
        const inicio = 10;
        const fin = 18;

        for (let i = inicio; i < fin; i += 2) {
            let hInicio = (i < 10 ? "0" : "") + i + ":00"; // Añadimos padding 0
            let hFin = ((i + 2) < 10 ? "0" : "") + (i + 2) + ":00"; // Añadimos padding 0
            let texto = hInicio + " - " + hFin;

            let opcion = document.createElement("option");
            opcion.value = texto;
            opcion.text = texto;
            selectHora.appendChild(opcion);
        }
    }
}


function actualizarTotal() {
    const tipo = document.getElementById('tipoEntrega').value;
    const zonaSeleccionada = document.getElementById('zonaEnvio').value;
    const productoTotalInput = document.getElementById('productoTotal');

    // Elementos del resumen (modificados en el HTML/PHP)
    const costoEnvioSpan = document.getElementById('costoEnvio');
    const totalFinalSpan = document.getElementById('totalFinal');

    // Obtener el total base del producto
    const totalProducto = parseFloat(productoTotalInput.value || 0);

    let costoEnvio = 0.00;

    // Lógica de cálculo de envío
    if (tipo === 'delivery' && zonaSeleccionada !== '' && tarifasEnvio[zonaSeleccionada]) {
        // Si es delivery y se eligió una zona válida, asignamos la tarifa
        costoEnvio = tarifasEnvio[zonaSeleccionada];
    }

    const totalConEnvio = totalProducto + costoEnvio;

    // Actualizar el resumen
    costoEnvioSpan.textContent = `$${costoEnvio.toFixed(2)}`; // Mostrar el costo de envío

    // Mostrar el total final
    totalFinalSpan.textContent = `$${totalConEnvio.toFixed(2)}`;
}