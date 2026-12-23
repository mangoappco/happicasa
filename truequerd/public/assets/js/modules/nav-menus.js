/**
 * TruequeRD - Menús M3 (Dropdown de Escritorio y Modal Bottom Sheet Móvil)
 */

export function initNavMenus() {
    const triggers = document.querySelectorAll('[data-menu-toggle]');

    function closeAllDropdowns(exceptId = null) {
        triggers.forEach((btn) => {
            const targetId = btn.getAttribute('data-menu-toggle');
            if (!targetId || targetId === exceptId) return;
            const menu = document.getElementById(targetId);
            if (menu) menu.classList.add('trd-hidden');
            btn.setAttribute('aria-expanded', 'false');
        });
    }

    triggers.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const targetId = btn.getAttribute('data-menu-toggle');
            if (!targetId) return;
            const menu = document.getElementById(targetId);
            if (!menu) return;

            const isClosed = menu.classList.contains('trd-hidden');
            closeAllDropdowns(targetId);

            if (isClosed) {
                menu.classList.remove('trd-hidden');
                btn.setAttribute('aria-expanded', 'true');
            } else {
                menu.classList.add('trd-hidden');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.trd-menu-wrap')) {
            closeAllDropdowns();
        }
    });

    const sheetBackdrop = document.getElementById('mobileNavSheet');
    const openSheetBtns = document.querySelectorAll('[data-sheet-open]');
    const closeSheetBtns = document.querySelectorAll('[data-sheet-close]');

    function closeSheet() {
        if (sheetBackdrop) {
            sheetBackdrop.classList.add('trd-hidden');
        }
    }

    openSheetBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (sheetBackdrop) {
                sheetBackdrop.classList.remove('trd-hidden');
            }
        });
    });

    closeSheetBtns.forEach((btn) => {
        btn.addEventListener('click', closeSheet);
    });

    if (sheetBackdrop) {
        sheetBackdrop.addEventListener('click', (e) => {
            if (e.target === sheetBackdrop) {
                closeSheet();
            }
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAllDropdowns();
            closeSheet();
        }
    });
}
