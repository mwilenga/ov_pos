const CACHE_NAME = 'app-cache-v1';
const urlsToCache = [
  '/',
  '/pwa/manifest.json',
  '/images/pwa/icon-192x192.png',
  // Add other critical assets
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.addAll(urlsToCache))
  );
});

self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => response || fetch(event.request))
  );
});