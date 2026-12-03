
document.addEventListener('DOMContentLoaded', () => {
    // Confirmación antes de realizar eliminaciones.
    const deleteForms = document.querySelectorAll('.form-eliminar');

    deleteForms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            const confirmed = confirm(
                '¿Estás seguro de que deseas eliminar este registro?'
            );

            if (!confirmed) {
                event.preventDefault();
            }
        });
    });
});
