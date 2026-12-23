/**
 * Formulario de Publicación de Ideas - Subcategorías dinámicas por categoría
 */
export function initIdeaForm() {
    const catSelect = document.getElementById('categoria_id');
    const subSelect = document.getElementById('subcategoria_id');
    if (!catSelect || !subSelect) return;

    const baseUrl = document.body.getAttribute('data-base-url') || '';

    catSelect.addEventListener('change', async () => {
        const catId = catSelect.value;
        subSelect.innerHTML = '<option value="">Cargando subtemas...</option>';
        if (!catId) {
            subSelect.innerHTML = '<option value="">Selecciona una subcategoría</option>';
            return;
        }
        try {
            const resp = await fetch(`${baseUrl}/api/subcategorias/${encodeURIComponent(catId)}`);
            const data = await resp.json();
            const rows = data.subcategorias || [];
            subSelect.innerHTML = '<option value="">Selecciona una subcategoría</option>';
            rows.forEach((row) => {
                const opt = document.createElement('option');
                opt.value = String(row.id);
                opt.textContent = row.nombre;
                subSelect.appendChild(opt);
            });
        } catch {
            subSelect.innerHTML = '<option value="">Subtemas no disponibles</option>';
        }
    });
}
