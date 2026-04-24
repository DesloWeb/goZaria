const CACHE_NAME = 'myzaria-v1';

const PRECACHE = [
  '/index.php',
  '/users/gz-orders.php',
  '/users/gz-rider.php',
  '/users/gz-sender.php',
  '/users/gz-reserves.php',
  '/users/gz-groceries.php',
  '/users/gz-fastfood.php',
  '/assets/css/main.css',
  '/assets/js/app.js',
  '/assets/js/script.js',
  '/assets/logo/myzaria-small-white-logo1-1.png',
  '/assets/logo/myzaria-small-black-logo1-1.png',
  '/offline.php'
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache => cache.addAll(PRECACHE))
  );
  self.skipWaiting();
});

self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(keys =>
      Promise.all(keys.filter(k => k !== CACHE_NAME).map(k => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', event => {
  const { request } = event;
  const url = new URL(request.url);

  // Only handle same-origin GET requests
  if (request.method !== 'GET' || url.origin !== self.location.origin) return;

  // Never cache admin or form POST-style endpoints
  if (url.pathname.startsWith('/gz-admin/') || url.pathname.startsWith('/ai-admin/')) return;

  const isStaticAsset =
    request.destination === 'style' ||
    request.destination === 'script' ||
    request.destination === 'image' ||
    request.destination === 'font';

  if (isStaticAsset) {
    // Cache-first for static assets
    event.respondWith(
      caches.match(request).then(cached => {
        if (cached) return cached;
        return fetch(request).then(res => {
          const clone = res.clone();
          caches.open(CACHE_NAME).then(cache => cache.put(request, clone));
          return res;
        });
      })
    );
  } else {
    // Network-first for HTML pages — fall back to cache, then offline page
    event.respondWith(
      fetch(request)
        .then(res => {
          const clone = res.clone();
          caches.open(CACHE_NAME).then(cache => cache.put(request, clone));
          return res;
        })
        .catch(() =>
          caches.match(request).then(cached => cached || caches.match('/offline.php'))
        )
    );
  }
});
