/**
 * Secure fetch wrapper with automatic CSRF handling
 * @param {string} url - The endpoint URL
 * @param {object} options - Fetch options
 * @returns {Promise} - Fetch promise
 */
function secureFetch(url, options = {}) {
    // Set default headers if none exist
    options.headers = options.headers || {};
    
    // Add CSRF token from global variable
    if (window.csrfToken) {
        options.headers['X-CSRF-TOKEN'] = window.csrfToken;
        options.headers['X-Requested-With'] = 'XMLHttpRequest';
    }
    
    // Only set credentials for same-origin requests
    if (isSameOrigin(url)) {
        options.credentials = 'same-origin';
    }
    
    return fetch(url, options);
}

function isSameOrigin(url) {
    // Check if URL is relative or matches current origin
    return url.startsWith('/') || 
           url.startsWith(window.location.origin) ||
           url.startsWith(base_url);
}