/**
 * Interacciones de Ficha de Idea (Compartir enlace + toggles)
 */
export function initIdeaDetail() {
    const shareBtn = document.getElementById('btnShareIdea');
    const shareFeedback = document.getElementById('shareIdeaFeedback');
    if (shareBtn) {
        shareBtn.addEventListener('click', async () => {
            const url = window.location.href;
            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(url);
                }
                if (shareFeedback) {
                    shareFeedback.textContent = 'Enlace copiado para compartir.';
                    shareFeedback.classList.remove('d-none');
                }
            } catch {
                if (shareFeedback) {
                    shareFeedback.textContent = url;
                    shareFeedback.classList.remove('d-none');
                }
            }
        });
    }
}
