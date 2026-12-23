/**
 * HappiCasaRD · CuidadoresRD - Cálculo referencial en vivo para «Diseña la despedida a su medida»
 */

export function initLegacyDesigner() {
    const form = document.getElementById('legacyDesignerForm');
    if (!form) return;

    const insumoSel = document.getElementById('insumo_id');
    const activeChk = document.getElementById('ds_familia_activa');
    const baseEl = document.getElementById('dsBaseVal');
    const descEl = document.getElementById('dsDescVal');
    const totalEl = document.getElementById('dsTotalVal');

    const formatRd = (val) => `RD$ ${val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;

    function recalc() {
        const opt = insumoSel?.selectedOptions?.[0];
        const piecePrice = parseFloat(opt?.getAttribute('data-price') || '0') || 0;
        const base = 8000 + piecePrice;
        const isActive = Boolean(activeChk?.checked);
        const desc = isActive ? Math.round(base * 0.15 * 100) / 100 : 0;
        const total = Math.round((base - desc) * 100) / 100;

        if (baseEl) baseEl.textContent = formatRd(base);
        if (descEl) descEl.textContent = `- ${formatRd(desc)}`;
        if (totalEl) totalEl.textContent = formatRd(total);
    }

    insumoSel?.addEventListener('change', recalc);
    activeChk?.addEventListener('change', recalc);
    recalc();
}
