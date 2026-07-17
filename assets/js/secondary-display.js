class SecondaryDisplay {
    constructor() {
        this.presentation = null;
        this.isConnected = false;
        this.retryCount = 0;
        this.maxRetries = 5;
        this.retryDelay = 1000; // 1 second
        this.displayUrl = null;
        this.messageQueue = [];
        this.reconnectTimeout = null;
        this.init();
    }

    init() {
        console.log('Initializing secondary display...');
        this.cleanup();
        
        // Set up the display URL
        const baseUrl = window.location.origin + window.location.pathname.split('/').slice(0, -1).join('/');
        this.displayUrl = baseUrl + '/pwa/secondary_display';
        console.log('Secondary display URL:', this.displayUrl);
        
        // Check for secondary display support
        if (window.PresentationRequest) {
            console.log('Using Presentation API');
            this.setupPresentationAPI();
        } else if (navigator.presentation) {
            console.log('Using legacy Presentation API');
            this.setupLegacyPresentationAPI();
        } else if (typeof window.getDisplays === 'function') {
            console.log('Using getDisplays API');
            this.setupSecondaryDisplay();
        } else {
            console.warn('No supported secondary display API found in this browser');
            this.attemptFallbackConnection();
        }
        
        // Set up message listener for reconnection
        window.addEventListener('message', this.handleWindowMessage.bind(this));
    }
    
    // Set up the Presentation API
    setupPresentationAPI() {
        try {
            // Check if Presentation API is available
            if (!navigator.presentation) {
                console.warn('Presentation API not available');
                this.attemptFallbackConnection();
                return;
            }
            
            // Create a new presentation request
            this.presentationRequest = new PresentationRequest(this.displayUrl);
            
            // Handle connection available
            navigator.presentation.defaultRequest = this.presentationRequest;
            
            // Set up connection available handler
            if (navigator.presentation.defaultRequest && 
                typeof navigator.presentation.defaultRequest.getAvailability === 'function') {
                
                navigator.presentation.defaultRequest.getAvailability()
                    .then(availability => {
                        console.log('Presentation display availability:', availability.value);
                        
                        // Listen for changes in display availability
                        if (availability && typeof availability.onchange === 'function') {
                            availability.onchange = () => {
                                console.log('Display availability changed:', availability.value);
                            };
                        }
                        
                        if (availability && availability.value) {
                            console.log('Presentation display available, attempting connection...');
                            this.attemptPresentationConnection();
                        } else {
                            console.warn('No presentation displays available, falling back to manual window');
                            this.attemptFallbackConnection();
                        }
                    })
                    .catch(error => {
                        console.error('Error checking presentation availability:', error);
                        this.attemptFallbackConnection();
                    });
            } else {
                console.warn('Presentation API getAvailability not supported, attempting direct connection');
                this.attemptPresentationConnection();
            }
            
            // Set up reconnection if presentation is closed (only if receiver is available)
            if (navigator.presentation.receiver) {
                try {
                    navigator.presentation.receiver.connectionList
                        .then(list => {
                            if (list && list.connections) {
                                list.connections.forEach(connection => {
                                    this.setupConnection(connection);
                                });
                                
                                if (typeof list.onconnectionavailable === 'function') {
                                    list.onconnectionavailable = event => {
                                        if (event && event.connection) {
                                            this.setupConnection(event.connection);
                                        }
                                    };
                                }
                            }
                        })
                        .catch(error => {
                            console.warn('Error setting up connection list:', error);
                        });
                } catch (e) {
                    console.warn('Error accessing connection list:', e);
                }
            }
            
        } catch (error) {
            console.error('Error setting up Presentation API:', error);
            this.attemptFallbackConnection();
        }
    }
    
    // Attempt to establish a presentation connection
    async attemptPresentationConnection() {
        try {
            console.log('Attempting to connect to presentation...');
            
            if (!this.presentationRequest) {
                console.error('Presentation request not initialized');
                this.attemptFallbackConnection();
                return;
            }
            
            if (typeof this.presentationRequest.start !== 'function') {
                console.error('PresentationRequest.start is not a function');
                this.attemptFallbackConnection();
                return;
            }
            
            try {
                const connection = await this.presentationRequest.start();
                
                if (connection) {
                    console.log('Presentation connection established');
                    this.setupConnection(connection);
                } else {
                    console.error('Received null connection from presentation request');
                    this.attemptFallbackConnection();
                }
            } catch (startError) {
                console.error('Error starting presentation:', startError);
                
                // Check if this is a user cancellation
                if (startError.name === 'NotAllowedError' || 
                    startError.name === 'AbortError' ||
                    startError.message && 
                    (startError.message.includes('user') || 
                     startError.message.includes('cancel'))) {
                    console.log('User cancelled presentation selection');
                } else {
                    this.attemptFallbackConnection();
                }
            }
        } catch (error) {
            console.error('Failed to start presentation:', error);
            this.attemptFallbackConnection();
        }
    }
    
    // Set up a connection with the presentation
    setupConnection(connection) {
        console.log('Setting up connection with presentation');
        
        connection.onconnect = () => {
            console.log('Connected to presentation');
            this.isConnected = true;
            this.presentation = connection;
            this.retryCount = 0;
            
            // Process any queued messages
            this.processMessageQueue();
            
            // Notify the presentation that we're ready
            this.sendMessage({ type: 'ready' });
        };
        
        connection.onclose = () => {
            console.log('Presentation connection closed');
            this.handleDisconnect();
        };
        
        connection.onterminate = () => {
            console.log('Presentation terminated');
            this.handleDisconnect();
        };
    }
    
    // Attempt to use a fallback connection method
    attemptFallbackConnection() {
        console.log('Attempting fallback connection method...');
        
        // Reset retry count if this is a fresh attempt
        if (this.retryCount >= this.maxRetries) {
            this.retryCount = 0;
        }
        
        // Try to manually open the secondary display
        if (this.openManual()) {
            console.log('Fallback connection established');
            return true;
        }
        
        // If manual open failed, try again after a delay
        if (this.retryCount < this.maxRetries) {
            this.retryCount++;
            const delay = this.retryDelay * Math.pow(2, this.retryCount - 1);
            console.log(`Retrying in ${delay}ms (attempt ${this.retryCount}/${this.maxRetries})`);
            
            // Clear any existing timeout
            if (this.reconnectTimeout) {
                clearTimeout(this.reconnectTimeout);
            }
            
            this.reconnectTimeout = setTimeout(() => {
                this.attemptFallbackConnection();
            }, delay);
        } else {
            console.error('Max retry attempts reached. Could not connect to secondary display.');
            return false;
        }
        
        return false;
    }
    
    // Handle messages from the secondary display window
    handleWindowMessage(event) {
        // Only process messages from our own origin
        if (event.origin !== window.location.origin) {
            return;
        }
        
        try {
            const data = typeof event.data === 'string' ? JSON.parse(event.data) : event.data;
            
            if (data.type === 'ready') {
                console.log('Secondary display is ready');
                this.isConnected = true;
                this.processMessageQueue();
            }
        } catch (error) {
            console.error('Error processing window message:', error);
        }
    }
    
    // Set up secondary display using getDisplays API
    async setupSecondaryDisplay() {
        try {
            console.log('Setting up secondary display with getDisplays...');
            const displays = await window.getDisplays();
            console.log('Available displays:', displays);
            
            if (displays.length > 1) {
                const secondaryDisplay = displays.find(display => !display.isPrimary);
                if (secondaryDisplay) {
                    console.log('Secondary display found:', secondaryDisplay);
                    await this.showPresentation(secondaryDisplay);
                } else {
                    console.log('No secondary display found in getDisplays results');
                    this.attemptFallbackConnection();
                }
            } else {
                console.log('Only one display detected');
                this.attemptFallbackConnection();
            }

            // Listen for display changes
            window.addEventListener('displaychange', async () => {
                console.log('Display configuration changed');
                const updatedDisplays = await window.getDisplays();
                if (updatedDisplays.length > 1 && !this.isConnected) {
                    const secondaryDisplay = updatedDisplays.find(display => !display.isPrimary);
                    if (secondaryDisplay) {
                        await this.showPresentation(secondaryDisplay);
                    }
                } else if (updatedDisplays.length <= 1 && this.isConnected) {
                    this.closePresentation();
                }
            });
        } catch (error) {
            console.error('Error in setupSecondaryDisplay:', error);
            this.attemptFallbackConnection();
        }
    }


    async showPresentation(display) {
        console.log('Attempting to show presentation...');
        
        if (this.presentation) {
            console.log('Presentation already exists, updating content');
            this.updatePresentation({ total: 0, items: [] });
            return;
        }

        try {
            const presentationUrl = new URL(this.displayUrl);
            console.log('Presentation URL:', presentationUrl.toString());
            
            if (this.presentationRequest) {
                console.log('Using existing presentation request');
                const connection = await this.presentationRequest.start();
                this.handleConnection(connection);
            } else if (window.PresentationRequest) {
                console.log('Creating new presentation request');
                const request = new window.PresentationRequest([presentationUrl.toString()]);
                const connection = await request.start();
                this.handleConnection(connection);
            } else if (navigator.presentation && navigator.presentation.defaultRequest) {
                console.log('Using default presentation request');
                const connection = await navigator.presentation.defaultRequest.start();
                this.handleConnection(connection);
            } else if (display) {
                console.log('Using display object directly');
                const presentationInit = {
                    url: presentationUrl.toString(),
                    width: 800,
                    height: 480,
                    display: display
                };
                
                // This is a fallback for Chrome's experimental.secondDisplay API
                if (window.chrome && window.chrome.embedded && window.chrome.embedded.show) {
                    window.chrome.embedded.show(presentationUrl.toString(), presentationInit);
                    console.log('Using Chrome embedded API');
                }
            } else {
                console.error('No supported presentation method available');
                this.attemptFallbackConnection();
            }
        } catch (error) {
            console.error('Error showing presentation:', error);
            this.attemptFallbackConnection();
        }
    }

    handleConnection(connection) {
        console.log('Handling connection to secondary display');
        this.cleanup();
        
        this.presentation = connection;
        this.isConnected = true;
        this.retryCount = 0;
        
        const onConnect = () => {
            console.log('Secondary display connected');
            this.isConnected = true;
            this.retryCount = 0;
            // Process any queued messages
            this.processMessageQueue();
            // Initial update with empty cart
            this.updatePresentation({ total: 0, items: [] });
        };
        
        const onClose = () => {
            console.log('Secondary display connection closed');
            this.handleDisconnect();
        };
        
        const onError = (error) => {
            console.error('Secondary display connection error:', error);
            this.handleDisconnect();
        };
        
        // Set up event listeners
        if (connection.addEventListener) {
            connection.addEventListener('connect', onConnect);
            connection.addEventListener('close', onClose);
            connection.addEventListener('error', onError);
        } else if (connection.on) {
            // For older Presentation API
            connection.onconnect = onConnect;
            connection.onclose = onClose;
            connection.onerror = onError;
        }
        
        // Store cleanup functions
        this.cleanupFns = [
            () => {
                if (connection.removeEventListener) {
                    connection.removeEventListener('connect', onConnect);
                    connection.removeEventListener('close', onClose);
                    connection.removeEventListener('error', onError);
                }
            }
        ];
        
        // Trigger connect if already connected
        if (connection.state === 'connected') {
            onConnect();
        }
    }
    
    handleDisconnect() {
        if (this.isConnected) {
            this.isConnected = false;
            this.cleanup();
            this.attemptReconnect();
        }
    }
    
    attemptReconnect() {
        if (this.reconnectTimeout) {
            clearTimeout(this.reconnectTimeout);
        }
        
        if (this.retryCount < this.maxRetries) {
            this.retryCount++;
            const delay = this.retryDelay * Math.min(this.retryCount, 5); // Cap the delay
            
            console.log(`Attempting to reconnect (${this.retryCount}/${this.maxRetries}) in ${delay}ms...`);
            
            this.reconnectTimeout = setTimeout(() => {
                this.init();
            }, delay);
        } else {
            console.warn('Max reconnection attempts reached');
        }
    }

    cleanup() {
        // Clear any pending reconnection
        if (this.reconnectTimeout) {
            clearTimeout(this.reconnectTimeout);
            this.reconnectTimeout = null;
        }
        
        // Run cleanup functions
        if (this.cleanupFns) {
            this.cleanupFns.forEach(fn => fn());
            this.cleanupFns = [];
        }
        
        // Close the presentation if it exists
        if (this.presentation) {
            try {
                if (typeof this.presentation.close === 'function') {
                    this.presentation.close();
                } else if (typeof this.presentation.terminate === 'function') {
                    this.presentation.terminate();
                } else if (this.presentation.presentation && this.presentation.presentation.close) {
                    this.presentation.presentation.close();
                } else if (this.presentation.close) {
                    this.presentation.close();
                }
            } catch (error) {
                console.error('Error closing presentation:', error);
            } finally {
                this.presentation = null;
            }
        }
        
        this.isConnected = false;
    }

    sendMessage(message) {
        if (!this.isConnected || !this.presentation) {
            // Queue the message if not connected
            this.messageQueue.push(message);
            return false;
        }
        
        const messageStr = typeof message === 'string' ? message : JSON.stringify(message);
        
        try {
            // Try different ways to send the message based on the API
            if (this.presentation.postMessage) {
                this.presentation.postMessage(messageStr, '*');
            } else if (this.presentation.send) {
                this.presentation.send(messageStr);
            } else if (this.presentation.presentation && this.presentation.presentation.send) {
                this.presentation.presentation.send(messageStr);
            } else if (this.presentation.target && this.presentation.target.postMessage) {
                this.presentation.target.postMessage(messageStr, '*');
            } else {
                console.error('No supported send method found on presentation object');
                this.handleDisconnect();
                return false;
            }
            
            console.log('Sent message to secondary display:', message.type || message);
            return true;
        } catch (error) {
            console.error('Error sending message to secondary display:', error);
            this.handleDisconnect();
            return false;
        }
    }
    
    processMessageQueue() {
        if (!this.isConnected || this.messageQueue.length === 0) return;
        
        console.log(`Processing ${this.messageQueue.length} queued messages`);
        
        // Process all queued messages
        while (this.messageQueue.length > 0) {
            const message = this.messageQueue.shift();
            if (!this.sendMessage(message)) {
                // If sending fails, put the message back and stop
                this.messageQueue.unshift(message);
                break;
            }
        }
    }
    
    updatePresentation(data) {
        const message = {
            type: 'update',
            data: data,
            timestamp: new Date().toISOString()
        };
        
        this.sendMessage(message);
    }

    updateCart(cart, total) {
        if (!Array.isArray(cart)) {
            console.error('Invalid cart data:', cart);
            return;
        }
        
        try {
            const items = cart.map(item => ({
                id: item.item_id || item.id || Math.random().toString(36).substr(2, 9),
                name: item.name || 'Unknown Item',
                quantity: parseFloat(item.quantity) || 0,
                price: parseFloat(item.price) || 0,
                total: (parseFloat(item.price) || 0) * (parseFloat(item.quantity) || 0),
                discount: parseFloat(item.discount) || 0,
                tax: parseFloat(item.tax) || 0
            }));
            
            const subtotal = items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = items.reduce((sum, item) => sum + (item.tax || 0), 0);
            const discount = items.reduce((sum, item) => sum + (item.discount || 0), 0);
            const finalTotal = parseFloat(total) || subtotal + tax - discount;
            
            console.log(`Updating cart with ${items.length} items, total: ${finalTotal}`);
            
            this.updatePresentation({
                items: items,
                subtotal: subtotal,
                tax: tax,
                discount: discount,
                total: finalTotal,
                itemCount: items.reduce((sum, item) => sum + (item.quantity || 0), 0),
                timestamp: new Date().toLocaleTimeString(),
                date: new Date().toLocaleDateString()
            });
            
        } catch (error) {
            console.error('Error preparing cart data for secondary display:', error);
        }
    }
    
    // Fallback method to manually open the secondary display
    openManual() {
        try {
            // If we already have a window and it's not closed, focus it
            if (this.presentation && !this.presentation.closed) {
                console.log('Secondary display window already open, focusing...');
                this.presentation.focus();
                return true;
            }
            
            // Set window dimensions and position
            const width = 800;
            const height = 600;
            const left = (window.screen.width - width) / 2 + (window.screenLeft || window.screenX || 0);
            const top = (window.screen.height - height) / 2 + (window.screenTop || window.screenY || 0);
            
            // Window features
            const features = [
                `width=${width}`,
                `height=${height}`,
                `left=${Math.max(0, left)}`,
                `top=${Math.max(0, top)}`,
                'resizable=yes',
                'scrollbars=yes',
                'location=no',
                'menubar=no',
                'toolbar=no',
                'status=no'
            ].join(',');
            
            // Build the URL for the secondary display
            const baseUrl = window.location.origin;
            const pathParts = window.location.pathname.split('/').filter(Boolean);
            // Remove the current file name if present
            if (pathParts.length > 0 && pathParts[pathParts.length - 1].includes('.')) {
                pathParts.pop();
            }
            const basePath = pathParts.join('/');
            const secondaryDisplayUrl = `${baseUrl}/${basePath ? basePath + '/' : ''}pwa/secondary_display`;
            
            console.log('Opening secondary display at:', secondaryDisplayUrl);
            
            // Try to open the window
            const win = window.open(secondaryDisplayUrl, 'secondaryDisplay', features);
            
            if (!win) {
                throw new Error('Popup was blocked by the browser');
            }
            
            this.presentation = win;
            this.isConnected = true;
            
            // Handle messages from the secondary display
            const onMessage = (event) => {
                try {
                    // Only process messages from our own origin
                    if (event.origin !== window.location.origin) {
                        return;
                    }
                    
                    // Only process messages from our window
                    if (event.source !== win) {
                        return;
                    }
                    
                    const data = typeof event.data === 'string' ? JSON.parse(event.data) : event.data;
                    
                    if (data.type === 'ready') {
                        console.log('Secondary display is ready');
                        this.isConnected = true;
                        this.processMessageQueue();
                    }
                } catch (e) {
                    console.error('Error processing message from secondary display:', e);
                }
            };
            
            // Handle window close
            const onBeforeUnload = () => {
                console.log('Secondary display window closed');
                this.handleDisconnect();
                window.removeEventListener('message', onMessage);
            };
            
            // Set up window close handler
            const checkWindowClosed = setInterval(() => {
                if (win.closed) {
                    clearInterval(checkWindowClosed);
                    onBeforeUnload();
                }
            }, 500);
            
            // Set up message listener
            window.addEventListener('message', onMessage);
            
            // Store cleanup function
            this.cleanupFns = [
                () => {
                    window.removeEventListener('message', onMessage);
                    clearInterval(checkWindowClosed);
                    if (win && !win.closed) {
                        win.close();
                    }
                }
            ];
            
            // Send initial data
            const sendInitMessage = () => {
                try {
                    if (win.closed) {
                        console.log('Secondary display window was closed before init');
                        return;
                    }
                    
                    win.postMessage({ type: 'init' }, window.location.origin);
                    console.log('Sent init message to secondary display');
                } catch (e) {
                    console.error('Error sending init message to secondary display:', e);
                }
            };
            
            // Try to send the init message immediately
            sendInitMessage();
            
            // And try again after a short delay in case the window isn't ready yet
            setTimeout(sendInitMessage, 500);
            
            return true;
            
        } catch (error) {
            console.error('Error opening secondary display window:', error);
            // Show a message to the user if popup was blocked
            if (error.message && error.message.includes('blocked')) {
                alert('Please allow popups for this site to use the customer display feature.');
            }
            return false;
        }
    }
}

// Create a global instance
window.secondaryDisplay = new SecondaryDisplay();
