console.log('PWA Handler - Handles service worker registration and install prompts');

// Constants for service worker registration
const SW_URL = '/vendbox.app/public/pwa/service-worker.js';
const SCOPE = '/vendbox.app/public/pwa/';

/**
 * Initialize the service worker
 */
function initializeServiceWorker() {
  // Only register service worker on the main document, not in iframes
  if (window.self !== window.top) {
    console.log('Not registering service worker in iframe');
    return;
  }

  // Wait for the page to be fully loaded
  window.addEventListener('load', () => {
    // Use a relative path for the service worker
    const swUrl = '/vendbox.app/public/pwa/service-worker.js';
    
    // First, unregister any existing service workers
    navigator.serviceWorker.getRegistrations()
      .then(registrations => {
        const unregisterPromises = registrations.map(registration => {
          console.log('Unregistering service worker:', registration.scope);
          return registration.unregister();
        });
        return Promise.all(unregisterPromises);
      })
      .then(() => {
        // Clear all caches
        return caches.keys().then(cacheNames => {
          return Promise.all(
            cacheNames.map(cacheName => {
              console.log('Deleting cache:', cacheName);
              return caches.delete(cacheName);
            })
          );
        });
      })
      .then(() => {
        // Register the new service worker
        console.log('Registering service worker:', swUrl);
        return navigator.serviceWorker.register(swUrl, {
          scope: '/vendbox.app/public/pwa/'
        });
      })
      .then(registration => {
        console.log('ServiceWorker registration successful with scope: ', registration.scope);
        setupServiceWorkerUpdates(registration);
      })
      .catch(error => {
        console.error('ServiceWorker registration failed: ', error);
      });
  });
  
  // Handle controller changes (when a new service worker takes over)
  let refreshing = false;
  navigator.serviceWorker.addEventListener('controllerchange', () => {
    if (!refreshing) {
      refreshing = true;
      console.log('New service worker activated. Reloading...');
      window.location.reload();
    }
  });
}

/**
 * Set up service worker update checks
 * @param {ServiceWorkerRegistration} registration - The service worker registration
 */
function setupServiceWorkerUpdates(registration) {
  // Check for updates every hour
  setInterval(() => {
    registration.update().catch(err => 
      console.log('ServiceWorker update check failed: ', err)
    );
  }, 60 * 60 * 1000);
  
  // Listen for updates
  registration.addEventListener('updatefound', () => {
    const newWorker = registration.installing;
    if (!newWorker) return;
    
    newWorker.addEventListener('statechange', () => {
      if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
        console.log('New content is available; please refresh.');
        // Show a notification to the user
        if (window.confirm('A new version is available. Reload now?')) {
          window.location.reload();
        }
      }
    });
  });

  // Check for updates when the page gains focus
  window.addEventListener('focus', () => {
    registration.update().catch(err => 
      console.log('Error checking for service worker updates:', err)
    );
  });

  // Initial update check
  registration.update().catch(err => 
    console.log('Error during initial update check:', err)
  );
}

// Only register service worker if supported
if ('serviceWorker' in navigator) {
  initializeServiceWorker();
}

// Install prompt handling removed as per user request
let deferredPrompt;

// Listen for beforeinstallprompt event but don't show custom UI
window.addEventListener('beforeinstallprompt', (e) => {
  // Prevent the default browser install prompt
  e.preventDefault();
  // Stash the event in case we want to use it later
  deferredPrompt = e;
  console.log('Installation available but no UI shown');
});

// Handle app installed event
window.addEventListener('appinstalled', (evt) => {
  console.log('PWA was installed');
  // You can track installations here if needed
});

// Detect if the app is running in standalone mode
function isRunningStandalone() {
  return (window.matchMedia('(display-mode: standalone)').matches) || 
         (window.navigator.standalone) || 
         document.referrer.includes('android-app://');
}

// If not in standalone mode, you might want to show install prompt
if (!isRunningStandalone()) {
  // You could show a message suggesting to install the app
  console.log('App is not running in standalone mode');
}

// Handle online/offline status
function updateOnlineStatus() {
  const statusIndicator = document.getElementById('online-status');
  if (statusIndicator) {
    if (navigator.onLine) {
      statusIndicator.textContent = 'Online';
      statusIndicator.className = 'online';
    } else {
      statusIndicator.textContent = 'Offline';
      statusIndicator.className = 'offline';
    }
  }
}

window.addEventListener('online', updateOnlineStatus);
window.addEventListener('offline', updateOnlineStatus);

// Initialize
updateOnlineStatus();
