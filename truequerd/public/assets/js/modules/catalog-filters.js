/**
 * TruequeRD - Filtros Rápidos de Catálogo
 * Maneja auto-envío de filtros sin JavaScript inline.
 */

export function initCatalogFilters() {
    const filterInputs = document.querySelectorAll('[data-auto-submit]');

    filterInputs.forEach(input => {
        input.addEventListener('change', function () {
            const form = this.closest('form');
            if (form) {
                form.submit();
            }
        });
    });
}
