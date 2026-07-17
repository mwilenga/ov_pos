/**
 * Z108 Secondary Display Controller
 * Handles the secondary display functionality for Z108 POS devices
 */
class Z108Display {
    constructor() {
        this.isZ108 = false;
        this.displayConnected = false;
        this.retryCount = 0;
        this.maxRetries = 3;
        this.retryDelay = 1000; // 1 second
        this.retryTimeout = null;
        this.messageQueue = [];
        
        // Initialize the display
        this.init();
    }
    
    /**
     * Initialize the Z108 display
     */
    init() {
        // Check if we're running on a Z108 device
        this.detectZ108().then(isZ108 => {
            this.isZ108 = isZ108;
            
            if (this.isZ108) {
                console.log('Z108 device detected, initializing secondary display...');
                this.setupDisplay();
            } else {
                console.log('Not running on Z108 device, secondary display not available');
            }
        }).catch(error => {
            console.error('Error detecting Z108 device:', error);
            this.isZ108 = false;
        });
    }
    
    /**
     * Detect if we're running on a Z108 device
     * @returns {Promise<boolean>} True if running on Z108
     */
    async detectZ108() {
        try {
            // Check for Z108 specific APIs or user agent
            const isZ108 = 
                typeof window.Android !== 'undefined' || // Common Android POS API
                navigator.userAgent.includes('Z108') ||
                document.documentElement.getAttribute('data-device') === 'z108';
                
            return isZ108;
        } catch (error) {
            console.error('Error in Z108 detection:', error);
            return false;
        }
    }
    
    /**
     * Set up the secondary display
     */
    setupDisplay() {
        if (!this.isZ108) {
            console.warn('Cannot setup display: Not running on Z108');
            return;
        }
        
        console.log('Setting up Z108 secondary display...');
        
        // Try to initialize the display
        this.initializeDisplay()
            .then(() => {
                console.log('Z108 secondary display initialized successfully');
                this.displayConnected = true;
                this.processMessageQueue();
            })
            .catch(error => {
                console.error('Failed to initialize Z108 display:', error);
                this.attemptReconnect();
            });
    }
    
    /**
     * Initialize the display using Z108 SDK/API
     */
    async initializeDisplay() {
        return new Promise((resolve, reject) => {
            try {
                // This is where we'd use the actual Z108 SDK
                // The implementation will depend on the specific API provided by Z108
                
                // Example implementation (replace with actual Z108 API calls):
                if (typeof window.Android !== 'undefined' && typeof window.Android.initializeSecondaryDisplay === 'function') {
                    // Using Android POS API
                    window.Android.initializeSecondaryDisplay();
                    resolve();
                } else {
                    // Fallback for testing on non-Z108 devices
                    console.warn('Z108 API not available, using test mode');
                    resolve();
                }
            } catch (error) {
                console.error('Error initializing Z108 display:', error);
                reject(error);
            }
        });
    }
    
    /**
     * Attempt to reconnect to the display
     */
    attemptReconnect() {
        if (this.retryCount >= this.maxRetries) {
            console.error('Max retry attempts reached. Could not connect to Z108 display.');
            return;
        }
        
        this.retryCount++;
        const delay = this.retryDelay * Math.pow(2, this.retryCount - 1);
        
        console.log(`Retrying Z108 display connection in ${delay}ms (attempt ${this.retryCount}/${this.maxRetries})`);
        
        // Clear any existing timeout
        if (this.retryTimeout) {
            clearTimeout(this.retryTimeout);
        }
        
        this.retryTimeout = setTimeout(() => {
            this.setupDisplay();
        }, delay);
    }
    
    /**
     * Send a message to the secondary display
     * @param {Object} data The data to send
     */
    sendMessage(data) {
        // Add to queue if not connected
        if (!this.displayConnected) {
            this.messageQueue.push(data);
            return;
        }
        
        try {
            // Send the message using Z108 API
            // Replace with actual Z108 API call
            if (typeof window.Android !== 'undefined' && typeof window.Android.sendToSecondaryDisplay === 'function') {
                window.Android.sendToSecondaryDisplay(JSON.stringify(data));
            } else {
                // Fallback for testing
                console.log('Sending to Z108 display:', data);
            }
        } catch (error) {
            console.error('Error sending message to Z108 display:', error);
            this.displayConnected = false;
            this.attemptReconnect();
        }
    }
    
    /**
     * Process any queued messages
     */
    processMessageQueue() {
        if (this.messageQueue.length === 0) return;
        
        console.log(`Processing ${this.messageQueue.length} queued messages`);
        
        // Process all queued messages
        while (this.messageQueue.length > 0) {
            const message = this.messageQueue.shift();
            this.sendMessage(message);
        }
    }
    
    /**
     * Update the display with cart data
     * @param {Object} cartData The cart data to display
     */
    updateCart(cartData) {
        if (!this.isZ108) return;
        
        const displayData = {
            type: 'cart_update',
            items: cartData.items || [],
            subtotal: cartData.subtotal || 0,
            tax: cartData.tax || 0,
            total: cartData.total || 0,
            itemCount: cartData.itemCount || 0,
            timestamp: new Date().toISOString()
        };
        
        this.sendMessage(displayData);
    }
    
    /**
     * Show a message on the secondary display
     * @param {string} message The message to display
     * @param {string} [type='info'] The message type (info, success, warning, error)
     */
    showMessage(message, type = 'info') {
        if (!this.isZ108) return;
        
        this.sendMessage({
            type: 'show_message',
            message: message,
            messageType: type
        });
    }
    
    /**
     * Clear the secondary display
     */
    clear() {
        if (!this.isZ108) return;
        
        this.sendMessage({
            type: 'clear_display'
        });
    }
    
    /**
     * Clean up resources
     */
    destroy() {
        if (this.retryTimeout) {
            clearTimeout(this.retryTimeout);
            this.retryTimeout = null;
        }
        
        // Clear any pending messages
        this.messageQueue = [];
        
        // Disconnect from the display
        try {
            if (typeof window.Android !== 'undefined' && typeof window.Android.disconnectSecondaryDisplay === 'function') {
                window.Android.disconnectSecondaryDisplay();
            }
        } catch (error) {
            console.error('Error disconnecting from Z108 display:', error);
        }
        
        this.displayConnected = false;
        this.isZ108 = false;
    }
}

// Create a global instance
window.z108Display = new Z108Display();

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = Z108Display;
}
