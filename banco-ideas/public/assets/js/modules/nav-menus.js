/**
 * AmorPeludo - Menús M3 (Dropdown de Escritorio y Modal Bottom Sheet Móvil)
 */

export function initNavMenus() {
    const triggers = document.querySelectorAll('[data-menu-toggle]');

    function closeAllDropdowns(exceptId = null) {
        triggers.forEach((btn) => {
            const targetId = btn.getAttribute('data-menu-toggle');
            if (!targetId || targetId === exceptId) return;
            const menu = document.getElementById(targetId);
            if (menu) menu.classList.add('d-none');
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

            const isClosed = menu.classList.contains('d-none');
            closeAllDropdowns(targetId);

            if (isClosed) {
                menu.classList.remove('d-none');
                btn.setAttribute('aria-expanded', 'true');
            } else {
                menu.classList.add('d-none');
                btn.setAttribute('aria-expanded', 'false');
            }
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.ap-menu-wrap')) {
            closeAllDropdowns();
        }
    });

    // Modal Bottom Sheet Móvil
    const sheetBackdrop = document.getElementById('mobileNavSheet');
    const openSheetBtns = document.querySelectorAll('[data-sheet-open]');
    const closeSheetBtns = document.querySelectorAll('[data-sheet-close]');

    function closeSheet() {
        if (sheetBackdrop) {
            sheetBackdrop.classList.add('d-none');
        }
    }

    openSheetBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (sheetBackdrop) {
                sheetBackdrop.classList.remove('d-none');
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
