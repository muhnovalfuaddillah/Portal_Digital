const CACHE_NAME = 'pembelajaran-digital-ma-v1';
const ASSETS = [
    '/',
    '/favicon.ico',
    '/manifest.json',
    '/icons/icon-192x192.png',
    '/icons/icon-512x512.png'
];

// Install Service Worker and Cache Assets
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(ASSETS).catch(err => {
                console.warn('Some assets failed to cache during install, this is normal for dynamic pages:', err);
            });
        })
    );
    self.skipWaiting();
});

// Activate Service Worker and Clean Old Caches
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.map((key) => {
                    if (key !== CACHE_NAME) {
                        return caches.delete(key);
                    }
                })
            );
        })
    );
    self.clients.claim();
});

// Network First, falling back to Cache
self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') return;
    
    // Only intercept requests from our own domain
    if (event.request.url.startsWith(self.location.origin)) {
        event.respondWith(
            fetch(event.request)
                .then((response) => {
                    // Optionally cache pages dynamically here if they are successful
                    return response;
                })
                .catch(() => {
                    return caches.match(event.request).then((cachedResponse) => {
                        if (cachedResponse) {
                            return cachedResponse;
                        }
                        // If offline and request is for a HTML page, we can return a basic message or let it fail
                        return new Response('Koneksi internet Anda terputus. Silakan periksa jaringan Anda.', {
                            headers: { 'Content-Type': 'text/plain; charset=utf-8' }
                        });
                    });
                })
        );
    }
});
