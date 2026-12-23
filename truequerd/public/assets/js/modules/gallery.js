/**
 * TruequeRD - Galería de Imágenes de Publicación
 * Reemplaza inline onclick por delegación de eventos limpia.
 */

export function initGallery() {
    const thumbs = document.querySelectorAll('[data-gallery-src]');
    const mainImg = document.getElementById('mainPhotoImg');

    if (!mainImg || thumbs.length === 0) return;

    thumbs.forEach(thumb => {
        thumb.addEventListener('click', function () {
            const newSrc = this.getAttribute('data-gallery-src');
            if (newSrc) {
                mainImg.src = newSrc;
                thumbs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });
}
