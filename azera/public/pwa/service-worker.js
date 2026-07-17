const CACHE_NAME = 'vendbox-cache-v5';
const BASE_PATH = '/vendbox.app/public';
const OFFLINE_URL = BASE_PATH + '/pwa/offline.html';

// Function to prepend base path to URLs
const withBasePath = (path) => {
  if (path.startsWith('http')) return path;
  // Ensure path starts with a single slash
  const cleanPath = path.startsWith('/') ? path : `/${path}`;
  return `${BASE_PATH}${cleanPath}`;
};

const CACHE_ASSETS = [
  // Core files
  withBasePath('/'),
  withBasePath('/pwa/manifest.json'),
  
  // Icons
  withBasePath('/pwa/icons/icon-192x192.png'),
  withBasePath('/pwa/icons/icon-512x512.png'),
  withBasePath('/pwa/icons/icon-32x32.png'),
  withBasePath('/pwa/icons/icon-16x16.png'),
  withBasePath('/pwa/icons/favicon.ico'),
  withBasePath('/pwa/icons/ms-icon-70x70.png'),
  withBasePath('/pwa/icons/ms-icon-144x144.png'),
  withBasePath('/pwa/icons/ms-icon-150x150.png'),
  withBasePath('/pwa/icons/ms-icon-310x150.png'),
  withBasePath('/pwa/icons/ms-icon-310x310.png'),
  
  // CSS
  withBasePath('/css/pwa/items.css'),
  withBasePath('/css/pwa/header.css'),
  withBasePath('/css/pwa/footer.css'),
  withBasePath('/css/pwa/sales.css'),
  
  // JavaScript
  //withBasePath('/pwa/js/pwa-handler.js'),
  
  // Images
  withBasePath('/images/pwa/footer/home.png'),
  withBasePath('/images/pwa/footer/items.png'),
  withBasePath('/images/pwa/footer/sales.png'),
  withBasePath('/images/pwa/footer/logout.png'),
  withBasePath('/images/menubar/home.png'),
  withBasePath('/images/menubar/items.png'),
  withBasePath('/images/menubar/sales.png'),
  withBasePath('/images/menubar/logout.png'),
  
  // Local fonts
  withBasePath('/css/fontawesome/all.min.css'),
  withBasePath('/css/local-fonts.css'),
  withBasePath('/fonts/FontAwesome.otf'),
  withBasePath('/fonts/Arial.ttf'),
  withBasePath('/fonts/Arial.woff'),
  withBasePath('/fonts/fontawesome-webfont.eot'),
  withBasePath('/fonts/fontawesome-webfont.svg'),
  withBasePath('/fonts/fontawesome-webfont.ttf'),
  withBasePath('/fonts/fontawesome-webfont.woff'),
  
  // Theme fonts - Inter
  withBasePath('/fonts/inter/Inter-Regular.woff2'),
  withBasePath('/fonts/inter/Inter-Regular.woff'),
  withBasePath('/fonts/inter/Inter-Medium.woff2'),
  withBasePath('/fonts/inter/Inter-Medium.woff'),
  withBasePath('/fonts/inter/Inter-Bold.woff2'),
  withBasePath('/fonts/inter/Inter-Bold.woff'),
  
  // Open Sans
  withBasePath('/fonts/opensans/OpenSans-Regular.woff2'),
  withBasePath('/fonts/opensans/OpenSans-Regular.woff'),
  withBasePath('/fonts/opensans/OpenSans-Light.woff2'),
  withBasePath('/fonts/opensans/OpenSans-Light.woff'),
  withBasePath('/fonts/opensans/OpenSans-Bold.woff2'),
  withBasePath('/fonts/opensans/OpenSans-Bold.woff'),
  withBasePath('/fonts/opensans/OpenSans-Italic.woff2'),
  withBasePath('/fonts/opensans/OpenSans-Italic.woff'),
  
  // Lato
  withBasePath('/fonts/lato/Lato-Regular.woff2'),
  withBasePath('/fonts/lato/Lato-Regular.woff'),
  withBasePath('/fonts/lato/Lato-Light.woff2'),
  withBasePath('/fonts/lato/Lato-Light.woff'),
  withBasePath('/fonts/lato/Lato-Bold.woff2'),
  withBasePath('/fonts/lato/Lato-Bold.woff'),
  
  // Roboto
  withBasePath('/fonts/roboto/Roboto-Regular.woff2'),
  withBasePath('/fonts/roboto/Roboto-Regular.woff'),
  withBasePath('/fonts/roboto/Roboto-Light.woff2'),
  withBasePath('/fonts/roboto/Roboto-Light.woff'),
  withBasePath('/fonts/roboto/Roboto-Medium.woff2'),
  withBasePath('/fonts/roboto/Roboto-Medium.woff'),
  withBasePath('/fonts/roboto/Roboto-Bold.woff2'),
  withBasePath('/fonts/roboto/Roboto-Bold.woff')
];

// Cache strategy: Cache First, falling back to network
const CACHE_FIRST_URLS = [
  // Add paths that should be cached first (e.g., images, fonts, etc.)
  withBasePath('/images/'),
  withBasePath('/css/'),
  withBasePath('/js/'),
  withBasePath('/pwa/icons/')
];

// Network First, falling back to cache
const NETWORK_FIRST_URLS = [
  // Add paths that should be fetched from network first
  withBasePath('/api/')
];

// Install event - cache all static assets
self.addEventListener('install', event => {
  console.log('Service Worker: Installing...');
  
  // Skip waiting to activate the new service worker immediately
  self.skipWaiting();
  
  // Cache all static assets
  event.waitUntil(
    (async () => {
      try {
        const cache = await caches.open(CACHE_NAME);
        console.log('Service Worker: Caching app shell...');
        await cache.addAll(CACHE_ASSETS);
        console.log('Service Worker: App shell cached');
      } catch (error) {
        console.error('Service Worker: Error caching app shell:', error);
        // Don't fail the installation if caching fails
      }
    })()
  );
});

// Activate event - clean up old caches
self.addEventListener('activate', event => {
  console.log('Service Worker: Activating...');
  
  event.waitUntil(
    (async () => {
      // Enable navigation preload if supported
      if ('navigationPreload' in self.registration) {
        await self.registration.navigationPreload.enable();
      }
      
      // Claim control over all clients immediately
      await self.clients.claim();
      
      // Clean up old caches
      const cacheNames = await caches.keys();
      await Promise.all(
        cacheNames.map(cache => {
          if (cache !== CACHE_NAME) {
            console.log('Service Worker: Clearing old cache:', cache);
            return caches.delete(cache);
          }
        })
      );
      
      console.log('Service Worker: Activated and ready to handle fetches');
    })()
  );
});

// Helper: Check if request URL matches any of the given patterns
const isMatchingUrl = (url, patterns) => {
  return patterns.some(pattern => url.pathname.startsWith(pattern));
};

// Helper: Cache first strategy
const cacheFirst = async (request) => {
  try {
    // Try to get from cache first
    const cachedResponse = await caches.match(request);
    if (cachedResponse) {
      console.log('Cache hit:', request.url);
      return cachedResponse;
    }

    // If not in cache, fetch from network
    console.log('Cache miss, fetching:', request.url);
    
    // For navigation requests, use network first
    if (request.mode === 'navigate') {
      try {
        const networkResponse = await fetch(request);
        if (networkResponse && networkResponse.status === 200) {
          // Cache the successful response
          const responseToCache = networkResponse.clone();
          const cache = await caches.open(CACHE_NAME);
          await cache.put(request, responseToCache);
        }
        return networkResponse;
      } catch (error) {
        // If network fails, return offline page
        return caches.match(OFFLINE_URL);
      }
    }
    
    // For other requests, try network first, then cache
    try {
      const networkResponse = await fetch(request);
      
      // Don't cache non-GET requests or non-200 responses
      if (request.method !== 'GET' || !networkResponse || networkResponse.status !== 200 || networkResponse.type !== 'basic') {
        return networkResponse;
      }
      
      // Clone the response for caching
      const responseToCache = networkResponse.clone();
      const cache = await caches.open(CACHE_NAME);
      await cache.put(request, responseToCache);
      
      return networkResponse;
    } catch (error) {
      // If network fails and it's not a navigation request, return the error
      throw error;
    }
  } catch (error) {
    console.error('Cache first strategy failed:', error);
    throw error;
  }
};

// Helper: Network first strategy
const networkFirst = async (request) => {
  try {
    // Try to fetch from network first
    const response = await fetch(request);
    
    // If we got a valid response, cache it
    if (response && response.status === 200) {
      console.log('Network response, caching:', request.url);
      const responseToCache = response.clone();
      const cache = await caches.open(CACHE_NAME);
      await cache.put(request, responseToCache);
    } else {
      // If response is not OK, try cache
      throw new Error('Network response was not OK');
    }
    
    return response;
  } catch (error) {
    console.log('Network failed, trying cache for:', request.url);
    
    // If this is a navigation request, try to get the offline page first
    if (request.mode === 'navigate') {
      const cachedPage = await caches.match(request) || await caches.match(OFFLINE_URL);
      if (cachedPage) return cachedPage;
    }
    
    // For other requests, try to get from cache
    const cachedResponse = await caches.match(request);
    if (cachedResponse) {
      return cachedResponse;
    }
    
    // If nothing is found in cache, return the offline page for HTML requests
    if (request.headers.get('Accept').includes('text/html')) {
      return caches.match(OFFLINE_URL);
    }
    
    throw error;
  }
};

// Helper function to check if URL is in our scope
const isInScope = (url) => {
  return url.pathname.startsWith(BASE_PATH);
};

// Fetch event - handle different strategies
self.addEventListener('fetch', event => {
  // Skip non-GET requests and browser extensions
  if (event.request.method !== 'GET' || 
      event.request.cache === 'only-if-cached' && event.request.mode !== 'same-origin') {
    return;
  }
  
  const url = new URL(event.request.url);
  
  // Skip cross-origin requests and requests outside our scope
  if (!url.origin.startsWith(self.location.origin) || !isInScope(url)) {
    return;
  }
  
  // For same-origin requests, ensure we're using the correct base path
  const requestUrl = url.pathname.startsWith(BASE_PATH) ? 
    event.request : 
    new Request(BASE_PATH + url.pathname + url.search, event.request);
  
  // Handle navigation requests (HTML pages)
  if (event.request.mode === 'navigate') {
    event.respondWith(
      (async () => {
        try {
          // Try network first
          const networkResponse = await fetch(requestUrl);
          if (networkResponse && networkResponse.status === 200) {
            // Cache the successful response
            const responseToCache = networkResponse.clone();
            const cache = await caches.open(CACHE_NAME);
            await cache.put(requestUrl, responseToCache);
          }
          return networkResponse;
        } catch (error) {
          console.log('Network failed, trying cache for navigation:', requestUrl);
          // Try to get from cache
          const cachedResponse = await caches.match(requestUrl);
          if (cachedResponse) {
            return cachedResponse;
          }
          // Return offline page as last resort
          return caches.match(OFFLINE_URL);
        }
      })()
    );
    return;
  }
  
  // For API requests, use network first, then cache
  if (url.pathname.includes('/api/')) {
    event.respondWith(networkFirst(requestUrl));
    return;
  }
  
  // For static assets, use cache first
  if (isMatchingUrl(url, CACHE_FIRST_URLS)) {
    event.respondWith(cacheFirst(requestUrl));
    return;
  }
  
  // For other requests, use cache first with network fallback
  event.respondWith(cacheFirst(requestUrl));
});