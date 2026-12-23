/**
 * CuidadoresRD - Auto-submit de filtros en directorio
 */

export function initCatalogFilters() {
    const form = document.getElementById('catalogFilterForm');
    if (!form) return;

    form.querySelectorAll('[data-auto-submit="1"]').forEach((el) => {
        el.addEventListener('change', () => form.submit());
    });
}
