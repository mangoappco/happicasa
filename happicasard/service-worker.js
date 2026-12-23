const CACHE_NAME = 'happicasard-v6';
const CORE_ASSETS = [
    './',
    './index.html',
    './manifest.json',
    './assets/css/tokens.css',
    './assets/css/hub.css',
    './assets/js/hub.js',
    './assets/img/logo-happicasard.png',
    './assets/img/slides/slide-cuidadores.webp',
    './assets/img/slides/slide-amorpeludo.webp',
    './assets/img/slides/slide-trueque.webp',
    './assets/img/slides/slide-ideas.webp',
    './assets/img/slides/slide-rutas.webp',
    './icons/icon-192.png',
    './icons/icon-512.png'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(CORE_ASSETS)).then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
        ).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') return;
    event.respondWith(
        fetch(event.request)
            .then((response) => {
                if (response && response.status === 200 && response.type === 'basic') {
                    const copy = response.clone();
                    caches.open(CACHE_NAME).then((cache) => cache.put(event.request, copy));
                }
                return response;
            })
            .catch(() => caches.match(event.request))
    );
});
