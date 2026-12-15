/**
 * Gestión dinámica de subcategorías en el formulario de productos.
 */
document.addEventListener('DOMContentLoaded', () => {
    const categoriaSelect = document.getElementById('categoria_id');
    const subcategoriaSelect = document.getElementById('subcategoria_id');

    if (!categoriaSelect || !subcategoriaSelect) {
        return;
    }

    function actualizarSubcategorias() {
        const categoriaId = categoriaSelect.value;

        Array.from(subcategoriaSelect.options).forEach(option => {
            if (!option.value) return;

            const perteneceCategoria =
                option.dataset.categoriaId === categoriaId;

            option.hidden = !perteneceCategoria;
            option.disabled = !perteneceCategoria;
        });

        const seleccionada = subcategoriaSelect.selectedOptions[0];

        if (
            seleccionada &&
            seleccionada.value &&
            seleccionada.dataset.categoriaId !== categoriaId
        ) {
            subcategoriaSelect.value = '';
        }

        subcategoriaSelect.disabled = !categoriaId;
    }

    categoriaSelect.addEventListener('change', actualizarSubcategorias);

    actualizarSubcategorias();
});