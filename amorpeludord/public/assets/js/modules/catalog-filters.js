/**
 * AmorPeludo - Filtros del Catálogo de Proveedores
 */

export function initCatalogFilters() {
    const form = document.getElementById('catalogFilterForm');
    if (!form) return;

    const autoFields = form.querySelectorAll('[data-auto-submit="1"]');
    autoFields.forEach((field) => {
        field.addEventListener('change', () => {
            form.submit();
        });
    });
}
