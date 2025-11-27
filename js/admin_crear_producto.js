const fileInput = document.getElementById('fileInput');
const dropZone = document.getElementById('dropZone');
const initialContent = document.getElementById('initialContent');
const previewContent = document.getElementById('previewContent');
const imgPreview = document.getElementById('imgPreview');

fileInput.addEventListener('change', function (e) {
    const file = this.files[0]; // Tomamos el primer archivo

    if (file) {
        // 1. Crear un lector de archivos
        const reader = new FileReader();

        // 2. Cuando termine de leer la imagen...
        reader.onload = function (event) {
            // Asignamos la imagen al src de la etiqueta img
            imgPreview.src = event.target.result;

            // Ocultamos el texto de "subir" y mostramos la preview
            initialContent.style.display = 'none';
            previewContent.style.display = 'block';

            // Le damos estilo de éxito al borde
            dropZone.classList.add('has-file');
        }

        // 3. Leer el archivo como URL
        reader.readAsDataURL(file);
    } else {
        // Si el usuario cancela, volvemos al estado original
        initialContent.style.display = 'block';
        previewContent.style.display = 'none';
        dropZone.classList.remove('has-file');
    }
});