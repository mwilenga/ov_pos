<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Display</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #ddd;
        }
        
        .header h1 {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .cart-items {
            margin-bottom: 20px;
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid var(--border-color);
            align-items: flex-start;
        }
        
        .item-details {
            flex: 1;
            margin-right: 10px;
        }
        
        .item-name {
            font-weight: 500;
            margin-bottom: 3px;
            word-break: break-word;
        }
        
        .item-price {
            font-weight: bold;
            text-align: right;
            white-space: nowrap;
            min-width: 70px;
        }
        
        .item-quantity {
            color: var(--text-muted);
            font-size: 0.9em;
        }
        
        .item-total {
            font-weight: bold;
            color: var(--secondary-color);
        }
        
        .totals {
            background-color: #f5f5f5;
            padding: 15px;
            border-radius: 4px;
            margin: 20px -15px -15px -15px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .total-row:last-child {
            margin-bottom: 0;
            padding-top: 8px;
            border-top: 1px solid var(--border-color);
            font-size: 1.1em;
            font-weight: bold;
        }
        
        .total-label {
            color: var(--text-muted);
        }
        
        .total-amount {
            font-weight: bold;
        }
        
        .timestamp {
            text-align: center;
            color: var(--text-muted);
            font-size: 12px;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid var(--border-color);
        }
        
        /* Animation for new items */
        @keyframes highlight {
            from { background-color: rgba(46, 204, 113, 0.3); }
            to { background-color: transparent; }
        }
        
        .highlight {
            animation: highlight 2s ease-out;
        }
        
        /* Responsive adjustments */
        @media (min-width: 768px) {
            .container {
                max-width: 500px;
                margin: 0 auto;
                min-height: 100vh;
                box-shadow: var(--shadow);
            }
            
            .cart-items {
                max-height: 55vh;
            }
        }
        
        /* Print styles */
        @media print {
            body {
                background: white;
            }
            
            .container {
                max-width: 100%;
                padding: 0;
                box-shadow: none;
            }
            
            .header {
                margin: 0;
                padding: 10px 0;
            }
            
            .cart-items {
                max-height: none;
                overflow: visible;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Customer Display</h1>
            <?php if (!empty($company)): ?>
                <div class="company-info"><?php echo html_escape($company); ?></div>
            <?php endif; ?>
        </div>
        
        <div class="cart-summary">
            <span>Items: <span id="itemCount">0</span></span>
            <span>Total: <span id="totalAmount"><?php echo to_currency(0); ?></span></span>
        </div>
        
        <div class="cart-items" id="cartItems">
            <div class="empty-cart">No items in cart</div>
        </div>
        
        <div class="timestamp" id="timestamp">
            <!-- Timestamp will be updated by JavaScript -->
        </div>
        
        <div class="no-print" style="text-align: center; margin-top: 15px;">
            <button onclick="window.print()" style="padding: 5px 15px; background: var(--primary-color); color: white; border: none; border-radius: 4px; cursor: pointer;">
                Print Receipt
            </button>
        </div>
    </div>

    <script>
        // Configuration
        const config = {
            currencySymbol: '<?php echo $currency_symbol; ?>',
            currencySide: '<?php echo $currency_side; ?>',
            showTaxes: <?php echo $receipt_show_taxes ? 'true' : 'false'; ?>
        };
        
        // Format currency based on position
        function formatCurrency(amount) {
            const formattedAmount = parseFloat(amount || 0).toFixed(2);
            if (config.currencySide === 'left') {
                return config.currencySymbol + formattedAmount;
            } else {
                return formattedAmount + config.currencySymbol;
            }
        }
        
        // Format item quantity with proper decimals
        function formatQuantity(quantity) {
            const decimals = <?php echo $quantity_decimals; ?>;
            return parseFloat(quantity).toFixed(decimals);
        }
        
        // Listen for messages from the main window
        function handleMessage(event) {
            try {
                // Handle both direct object messages and stringified JSON
                let data;
                if (typeof event.data === 'string') {
                    data = JSON.parse(event.data);
                } else if (typeof event.data === 'object') {
                    data = event.data;
                } else {
                    console.error('Received message with unsupported format:', event.data);
                    return;
                }
                
                console.log('Received message:', data);
                
                if (data.type === 'update') {
                    updateDisplay(data.data);
                } else if (data.type === 'init') {
                    console.log('Initializing secondary display');
                    // Send ready message back to parent
                    if (window.opener) {
                        window.opener.postMessage({ type: 'ready' }, '*');
                    }
                    // Also try to send through the presentation API if available
                    if (window.presentationConnection) {
                        window.presentationConnection.send(JSON.stringify({ type: 'ready' }));
                    }
                }
            } catch (e) {
                console.error('Error processing message:', e, 'Data:', event.data);
            }
        }
        
        // Listen for messages from parent window
        window.addEventListener('message', handleMessage);
        
        // Also listen for messages from the Presentation API
        if (window.presentationConnection) {
            window.presentationConnection.addEventListener('message', (event) => {
                try {
                    handleMessage({ data: JSON.parse(event.data) });
                } catch (e) {
                    console.error('Error parsing presentation message:', e);
                }
            });
        }
        
        // Send ready message when the window loads
        window.addEventListener('load', () => {
            console.log('Secondary display window loaded, sending ready message');
            if (window.opener) {
                window.opener.postMessage({ type: 'ready' }, '*');
            }
            if (window.presentationConnection) {
                window.presentationConnection.send(JSON.stringify({ type: 'ready' }));
            }
        });
        
        // Function to update the display with new cart data
        function updateDisplay(data) {
            console.log('Updating display with data:', data);
            
            const cartItems = document.getElementById('cartItems');
            const itemCountElement = document.getElementById('itemCount');
            const totalAmountElement = document.getElementById('totalAmount');
            const timestampElement = document.getElementById('timestamp');

            // Clear existing items
            cartItems.innerHTML = '';
            let itemCount = 0;
            let subtotal = 0;

            // Add new items
            if (data.items && data.items.length > 0) {
                data.items.forEach((item, index) => {
                    const itemElement = document.createElement('div');
                    itemElement.className = 'cart-item' + (index === data.items.length - 1 ? ' highlight' : '');
                    
                    const quantity = parseFloat(item.quantity) || 0;
                    const price = parseFloat(item.price) || 0;
                    const itemTotal = quantity * price;
                    
                    itemCount += quantity;
                    subtotal += itemTotal;
                    
                    itemElement.innerHTML = `
                        <div class="item-details">
                            <div class="item-name">${item.name || 'Item'}</div>
                            <div class="item-quantity">${formatQuantity(quantity)} x ${formatCurrency(price)}</div>
                        </div>
                        <div class="item-price">
                            <div class="item-total">${formatCurrency(itemTotal)}</div>
                        </div>
                    `;
                    
                    cartItems.appendChild(itemElement);
                });
            } else {
                cartItems.innerHTML = '<div class="empty-cart">No items in cart</div>';
            }

            // Update summary
            if (itemCountElement) {
                itemCountElement.textContent = itemCount;
            }
            
            // Update total
            if (data.total !== undefined) {
                totalAmount.textContent = formatCurrency(data.total);
            }
            
            // Update timestamp
            if (data.timestamp) {
                timestamp.textContent = `Last updated: ${data.timestamp}`;
            }
        }
        
        function formatCurrency(amount) {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD',
                minimumFractionDigits: 2
            }).format(amount);
        }
        
        // Initial update
        updateDisplay({ items: [], total: 0 });
    </script>
</body>
</html>
