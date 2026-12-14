/* dlhypnowrite service worker — public/static caching only. Private pages are never cached. */
const CACHE_VERSION = 'dlhw-v1.0.0';
const STATIC_CACHE = `${CACHE_VERSION}-static`;
const PUBLIC_CACHE = `${CACHE_VERSION}-public`;

const PRECACHE = [
    '/offline',
    '/manifest.webmanifest',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
];

const PUBLIC_PATHS = [
    '/',
    '/tentang',
    '/program',
    '/galeri',
    '/panduan-pwa',
    '/kontak',
    '/login',
    '/offline',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(PUBLIC_CACHE)
            .then((cache) => cache.addAll(PRECACHE))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(
                keys
                    .filter((key) => !key.startsWith(CACHE_VERSION))
                    .map((key) => caches.delete(key))
            ))
            .then(() => self.clients.claim())
    );
});

function isPublicPath(url) {
    if (url.origin !== self.location.origin) return false;
    if (PUBLIC_PATHS.includes(url.pathname)) return true;
    return url.pathname.startsWith('/galeri/');
}

self.addEventListener('fetch', (event) => {
    const request = event.request;
    if (request.method !== 'GET') return;

    const url = new URL(request.url);

    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request)
                .then((response) => {
                    if (response.ok && isPublicPath(url)) {
                        const copy = response.clone();
                        caches.open(PUBLIC_CACHE).then((cache) => cache.put(request, copy));
                    }
                    return response;
                })
                .catch(async () => {
                    const cached = await caches.match(request);
                    if (cached) return cached;
                    return caches.match('/offline');
                })
        );
        return;
    }

    if (url.origin === self.location.origin && (
        url.pathname.startsWith('/build/') ||
        url.pathname.startsWith('/icons/') ||
        url.pathname === '/manifest.webmanifest'
    )) {
        event.respondWith(
            caches.match(request).then((cached) => {
                if (cached) return cached;
                return fetch(request).then((response) => {
                    if (response.ok) {
                        const copy = response.clone();
                        caches.open(STATIC_CACHE).then((cache) => cache.put(request, copy));
                    }
                    return response;
                });
            })
        );
    }
});

self.addEventListener('message', (event) => {
    if (event.data === 'SKIP_WAITING') {
        self.skipWaiting();
    }
    if (event.data === 'CLEAR_USER_CACHES') {
        event.waitUntil(
            caches.keys().then((keys) => Promise.all(
                keys.filter((key) => key.includes('-user-')).map((key) => caches.delete(key))
            ))
        );
    }
});

self.addEventListener('push', (event) => {
    let data = {
        title: 'dlhypnowrite',
        body: 'Ada pembaruan di ruang belajar Anda.',
        url: '/dashboard',
    };

    try {
        if (event.data) data = { ...data, ...event.data.json() };
    } catch (error) {
        if (event.data) data.body = event.data.text();
    }

    event.waitUntil(
        self.registration.showNotification(data.title, {
            body: data.body,
            icon: '/icons/icon-192.png',
            badge: '/icons/icon-32.png',
            data: { url: data.url },
        })
    );
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const target = event.notification.data?.url || '/dashboard';
    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then((windows) => {
            const existing = windows.find((client) => client.url.includes(self.location.origin));
            if (existing) {
                existing.focus();
                existing.navigate(target);
                return;
            }
            return clients.openWindow(target);
        })
    );
});
