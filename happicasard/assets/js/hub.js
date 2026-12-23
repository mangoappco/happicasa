document.addEventListener('DOMContentLoaded', () => {
    const internalLinks = document.querySelectorAll('a[href^="#"]');
    internalLinks.forEach((link) => {
        link.addEventListener('click', (event) => {
            const targetId = link.getAttribute('href');
            if (!targetId || targetId === '#') return;
            const target = document.querySelector(targetId);
            if (!target) return;
            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('./service-worker.js').catch(() => {});
    }

    // Carrusel visual de portada
    const carousel = document.getElementById('hubCarousel');
    if (carousel) {
        const slides = Array.from(carousel.querySelectorAll('.hub-carousel__slide'));
        const dots = Array.from(carousel.querySelectorAll('.hub-carousel__dot'));
        const prevBtn = carousel.querySelector('[data-carousel-prev]');
        const nextBtn = carousel.querySelector('[data-carousel-next]');
        let currentIndex = 0;
        let timer = null;

        const showSlide = (index) => {
            if (!slides.length) return;
            currentIndex = (index + slides.length) % slides.length;
            slides.forEach((slide, idx) => {
                slide.classList.toggle('is-active', idx === currentIndex);
                slide.setAttribute('aria-hidden', idx === currentIndex ? 'false' : 'true');
            });
            dots.forEach((dot, idx) => {
                dot.classList.toggle('is-active', idx === currentIndex);
                dot.setAttribute('aria-pressed', idx === currentIndex ? 'true' : 'false');
            });
        };

        const startAuto = () => {
            if (timer) clearInterval(timer);
            timer = setInterval(() => showSlide(currentIndex + 1), 5000);
        };

        const stopAuto = () => {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        };

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                showSlide(currentIndex - 1);
                startAuto();
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                showSlide(currentIndex + 1);
                startAuto();
            });
        }
        dots.forEach((dot, idx) => {
            dot.addEventListener('click', () => {
                showSlide(idx);
                startAuto();
            });
        });

        carousel.addEventListener('mouseenter', stopAuto);
        carousel.addEventListener('mouseleave', startAuto);
        startAuto();
    }

    const btn = document.getElementById('btnInstallPwa');
    const hint = document.getElementById('pwaInstallHint');
    if (!btn) return;

    const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    if (isStandalone) {
        btn.hidden = true;
        return;
    }

    let deferredPrompt = null;

    window.addEventListener('beforeinstallprompt', (event) => {
        event.preventDefault();
        deferredPrompt = event;
    });

    window.addEventListener('appinstalled', () => {
        deferredPrompt = null;
        btn.disabled = true;
        const label = btn.querySelector('.hub-install-btn__label');
        if (label) label.textContent = 'App instalada';
        if (hint) hint.classList.add('d-none');
    });

    btn.addEventListener('click', async () => {
        if (deferredPrompt) {
            deferredPrompt.prompt();
            const choice = await deferredPrompt.userChoice;
            deferredPrompt = null;
            if (choice && choice.outcome === 'accepted') {
                btn.disabled = true;
                const label = btn.querySelector('.hub-install-btn__label');
                if (label) label.textContent = 'App instalada';
            }
            return;
        }

        if (hint) {
            const isIos = /iphone|ipad|ipod/i.test(navigator.userAgent);
            hint.textContent = isIos
                ? 'En iPhone/iPad: toca Compartir en Safari y luego "Agregar a pantalla de inicio".'
                : 'Abre el menú de tu navegador y selecciona "Instalar aplicación" o "Agregar a pantalla de inicio".';
            hint.classList.toggle('d-none');
        }
    });
});
