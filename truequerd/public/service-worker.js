/**
 * TruequeRD - Progressive Web App Service Worker
 * Proporciona caché offline resiliente, navegación offline y carga instantánea.
 */

const CACHE_NAME = 'truequerd-cache-v1';

// Recursos críticos para precargar durante la instalación
const PRECACHE_ASSETS = [
    './assets/css/design-system.css',
    './icons/icon-192.png',
    './icons/icon-512.png',
    './icons/apple-touch-icon.png',
    './manifest.json',
    './offline.html'
];

// 1. Instalación del Service Worker
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            console.log('[TruequeRD SW] Precaché de activos estáticos completado.');
            return cache.addAll(PRECACHE_ASSETS);
        }).then(() => self.skipWaiting())
    );
});

// 2. Activación y purga de versiones obsoletas de caché
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cache) => {
                    if (cache !== CACHE_NAME) {
                        console.log('[TruequeRD SW] Eliminando versión antigua de caché:', cache);
                        return caches.delete(cache);
                    }
                })
            );
        }).then(() => self.clients.claim())
    );
});

// 3. Estrategia de Carga y Manejo de Peticiones Fetch
self.addEventListener('fetch', (event) => {
    const request = event.request;

    // Ignorar peticiones que no sean GET (como envíos de formularios o chat POST)
    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);

    // No interceptar endpoints de la API en tiempo real de chat para evitar datos obsoletos
    if (url.pathname.includes('/api/chat/')) {
        return;
    }

    // A. Peticiones de Navegación HTML (Páginas): Estrategia Network-First con Fallback Offline
    if (request.mode === 'navigate' || (request.headers.get('accept') && request.headers.get('accept').includes('text/html'))) {
        event.respondWith(
            fetch(request)
                .then((networkResponse) => {
                    if (networkResponse && networkResponse.status === 200) {
                        const responseToCache = networkResponse.clone();
                        caches.open(CACHE_NAME).then((cache) => {
                            cache.put(request, responseToCache);
                        });
                    }
                    return networkResponse;
                })
                .catch(async () => {
                    // Si falla la red, intentar responder desde la caché local
                    const cachedResponse = await caches.match(request);
                    if (cachedResponse) {
                        return cachedResponse;
                    }
                    // Si no está en caché, servir la página de fallback offline
                    const offlinePage = await caches.match('./offline.html');
                    return offlinePage || new Response('Sin conexión a Internet. Por favor reconecta tu red.', {
                        headers: { 'Content-Type': 'text/plain; charset=utf-8' }
                    });
                })
        );
        return;
    }

    // B. Recursos Estáticos (CSS, Fuentes, Iconos, Imágenes WebP): Estrategia Cache-First
    event.respondWith(
        caches.match(request).then((cachedResponse) => {
            if (cachedResponse) {
                return cachedResponse;
            }

            return fetch(request).then((networkResponse) => {
                if (!networkResponse || networkResponse.status !== 200 || networkResponse.type !== 'basic') {
                    return networkResponse;
                }

                // Guardar copia en caché si es CSS, JS, imagen o fuente
                const responseToCache = networkResponse.clone();
                caches.open(CACHE_NAME).then((cache) => {
                    cache.put(request, responseToCache);
                });

                return networkResponse;
            });
        })
    );
});
