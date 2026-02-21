const CACHE_NAME = 'ekta-v4'; // Version update
const OFFLINE_URL = 'offline.html';

// Critical assets to cache immediately
const PRECACHE_ASSETS = [
    './',
    'index.php',
    'offline.html',
    'css/header.css',
    'css/footer.css',
    'css/index.css',
    'uploads/logo.jpg',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css',
    'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'
];

// Install Event
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            console.log('[SW] Pre-caching critical assets');
            // Use individual add for better debugging of failures
            return Promise.allSettled(
                PRECACHE_ASSETS.map(url => 
                    cache.add(url).catch(err => console.error(`[SW] Failed to pre-cache: ${url}`, err))
                )
            );
        })
    );
    self.skipWaiting();
});

// Activate Event
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cache) => {
                    if (cache !== CACHE_NAME) {
                        console.log('[SW] Deleting old cache:', cache);
                        return caches.delete(cache);
                    }
                })
            );
        }).then(() => self.clients.claim())
    );
});

// Fetch Event
self.addEventListener('fetch', (event) => {
    // Only handle GET requests
    if (event.request.method !== 'GET') return;

    // Skip chrome-extension and other non-http schemes
    if (!event.request.url.startsWith('http')) return;

    const url = new URL(event.request.url);

    // 1. Network-First Strategy for PHP/Dynamic pages
    if (url.pathname.endsWith('.php') || url.pathname === '/' || url.pathname.includes('/tools/')) {
        event.respondWith(
            fetch(event.request)
                .then((response) => {
                    // Clone and cache the successful request (only if status is 200)
                    if (response.status === 200) {
                        const responseClone = response.clone();
                        caches.open(CACHE_NAME).then((cache) => {
                            cache.put(event.request, responseClone);
                        });
                    }
                    return response;
                })
                .catch(() => {
                    return caches.match(event.request).then((cachedResponse) => {
                        return cachedResponse || caches.match(OFFLINE_URL);
                    });
                })
        );
    } 
    // 2. Cache-First Strategy for Static Assets and CDN resources
    else {
        event.respondWith(
            caches.match(event.request).then((cachedResponse) => {
                if (cachedResponse) return cachedResponse;

                return fetch(event.request).then((networkResponse) => {
                    // Handle fonts and static assets
                    if (!networkResponse || networkResponse.status !== 200) {
                        // For font files, if network fails and no cache, we might be hitting ERR_INSUFFICIENT_RESOURCES
                        // Return whatever we got from network
                        return networkResponse;
                    }

                    // Only cache successful responses
                    const responseToCache = networkResponse.clone();
                    caches.open(CACHE_NAME).then((cache) => {
                        // Use put to store the network response
                        cache.put(event.request, responseToCache);
                    });

                    return networkResponse;
                }).catch((error) => {
                    console.error('[SW] Fetch failed:', event.request.url, error);
                    // Fallback for images
                    if (event.request.destination === 'image') {
                        return caches.match('uploads/logo.jpg');
                    }
                });
            })
        );
    }
});

// Background Sync (Boilerplate for Forms)
self.addEventListener('sync', (event) => {
    if (event.tag === 'sync-kyc-form') {
        console.log('[SW] Syncing KYC Form...');
        // logic to send stored data when online
    }
});

// Push Notifications
self.addEventListener('push', (event) => {
    const data = event.data ? event.data.json() : { title: 'Ekta Coop', body: 'New Notice Available!' };
    const options = {
        body: data.body,
        icon: 'uploads/logo.jpg',
        badge: 'uploads/logo.jpg',
        vibrate: [100, 50, 100],
        data: { url: data.url || './' }
    };
    event.waitUntil(self.registration.showNotification(data.title, options));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    event.waitUntil(clients.openWindow(event.notification.data.url));
});
