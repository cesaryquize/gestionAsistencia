// public/js/main.js
document.addEventListener('DOMContentLoaded', function() {
    
    // Selecciona el formulario
    const form = document.querySelector('form');

    if (form) {
        // Agrega un "escuchador" para el evento 'submit' (cuando se envía)
        form.addEventListener('submit', function(event) {
            
            // Selecciona el campo de texto
            const descripcionInput = document.getElementById('Descripcion');
            
            // .trim() quita espacios en blanco al inicio y al final
            if (descripcionInput.value.trim() === '') {
                
                // Si está vacío, muestra una alerta
                alert('El nombre del área no puede estar vacío.');
                
                // Y lo más importante: detiene el envío del formulario
                event.preventDefault(); 
            }
        });
    }

});