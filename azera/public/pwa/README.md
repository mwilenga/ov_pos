# Vendbox PWA Documentation

This document provides information about the Progressive Web App (PWA) features of the Vendbox Point of Sale system.

## Features

- **Offline Support**: Works without an internet connection after the first load
- **Installable**: Can be installed on the home screen of mobile devices and desktops
- **App-like Experience**: Full-screen mode without browser UI
- **Fast Loading**: Caches resources for instant loading on subsequent visits
- **Responsive Design**: Works on all device sizes

## PWA Components

### Service Worker

The service worker (`service-worker.js`) handles:
- Caching of static assets
- Offline functionality
- Background sync (future)
- Push notifications (future)

### Web App Manifest

The `manifest.json` file provides:
- App name and icons
- Display settings
- Theme colors
- Start URL and scope

### PWA Handler

The `pwa-handler.js` script manages:
- Service worker registration
- Install prompt handling
- Online/offline status
- App installation

## Setup and Configuration

### Icons

Place your app icons in the `/public/pwa/icons/` directory with the following naming convention:

```
icon-192x192.png    // For Android/desktop
icon-512x512.png    // For Android/desktop
icon-16x16.png      // For browser favicon (16x16)
icon-32x32.png      // For browser favicon (32x32)
favicon.ico         // For browser favicon
```

### Splash Screens

For iOS splash screens, add the following to the header:

```html
<!-- Apple Touch Icons -->
<link rel="apple-touch-startup-image" href="/pwa/icons/splash-640x1136.png" media="(device-width: 320px) and (device-height: 568px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)">
<link rel="apple-touch-startup-image" href="/pwa/icons/splash-750x1334.png" media="(device-width: 375px) and (device-height: 667px) and (-webkit-device-pixel-ratio: 2) and (orientation: portrait)">
<link rel="apple-touch-startup-image" href="/pwa/icons/splash-1242x2208.png" media="(device-width: 414px) and (device-height: 736px) and (-webkit-device-pixel-ratio: 3) and (orientation: portrait)">
```

### Testing

To test the PWA features:

1. Open Chrome DevTools (F12)
2. Go to the "Application" tab
3. Check the "Service Workers" and "Manifest" sections
4. Use the "Offline" checkbox to test offline functionality
5. Use the "Add to Home Screen" button to test installation

### Debugging

Common issues and solutions:

1. **Service Worker Not Registering**
   - Check if the site is served over HTTPS (or localhost for development)
   - Verify the service worker file exists at the correct path

2. **App Not Installable**
   - Check the manifest.json for errors
   - Ensure all required icons are present
   - The site must be served over HTTPS (except localhost)

3. **Offline Not Working**
   - Check the service worker cache in DevTools > Application > Cache Storage
   - Verify the fetch event handler is correctly implemented

## Best Practices

1. **Cache Strategy**
   - Use cache-first for static assets (CSS, JS, images)
   - Use network-first for dynamic content (API calls)
   - Implement proper cache versioning

2. **Performance**
   - Preload critical resources
   - Use preconnect for external domains
   - Optimize images and other assets

3. **User Experience**
   - Show loading indicators during network requests
   - Provide feedback for offline actions
   - Implement proper error handling

## Future Enhancements

- Background sync for offline data synchronization
- Push notifications for order updates
- Periodic sync for data updates
- Web Share API for sharing receipts
- Web NFC for contactless payments
