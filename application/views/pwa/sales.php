<?php 
$this->load->view("pwa/partial/header"); 
// Check if resources are enabled
$resources_enabled = $this->config->item('resource_enable');
?>

<!-- Toast Notification Container -->
<div id="toast-container" style="position: fixed; top: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 10px;">
    <!-- Toasts will be inserted here -->
</div>

<style>
    /* Toast Notification Styles */
    .toast {
        padding: 12px 20px;
        border-radius: 4px;
        color: white;
        font-weight: 500;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        animation: slideIn 0.3s ease-out;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-width: 250px;
        max-width: 350px;
        opacity: 0;
        transform: translateX(100%);
        transition: opacity 0.3s, transform 0.3s;
    }

    .toast.show {
        opacity: 1;
        transform: translateX(0);
    }

    .toast.hide {
        opacity: 0;
        transform: translateX(100%);
    }

    .toast-success {
        background-color: #28a745;
    }

    .toast-error {
        background-color: #dc3545;
    }

    .toast-info {
        background-color: #17a2b8;
    }

    .toast-warning {
        background-color: #ffc107;
        color: #212529;
    }


    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
</style>

<?php
?>
<script>
    // Make dinner_tables_enabled available in JavaScript
    const dinnerTablesEnabled = <?php echo $dinner_tables_enabled ? 'true' : 'false'; ?>;
</script>
<style>
    /* Suspended Sales Modal Styles */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        overflow-y: auto;
    }
    
    .modal-content {
        background-color: #fff;
        margin: 2rem auto;
        padding: 20px;
        border-radius: 8px;
        max-width: 800px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
    }
    
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    
    .close-btn {
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #666;
    }
    
    .suspended-sales-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }
    
    .suspended-sale-item {
        background: #f9f9f9;
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 15px;
        transition: all 0.2s;
    }
    
    .suspended-sale-item:hover {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }
    
    .sale-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-weight: 600;
    }
    
    .sale-id {
        color: #333;
    }
    
    .sale-date {
        color: #666;
        font-size: 0.9em;
    }
    
    .sale-customer {
        margin: 8px 0;
        font-weight: 500;
    }
    
    .sale-total {
        color: #2c7be5;
        font-weight: 600;
        margin: 8px 0;
    }
    
    .sale-actions {
        display: flex;
        gap: 10px;
        margin-top: 12px;
    }
    
    .btn-restore, .btn-delete {
        padding: 6px 12px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .btn-restore {
        background-color: #2c7be5;
        color: white;
    }
    
    .btn-restore:hover {
        background-color: #1a68d1;
    }
    
    .btn-delete {
        background-color: #ff5b5c;
        color: white;
    }
    
    .btn-delete:hover {
        background-color: #e74a4b;
    }
    
    /* Suspended button in cart header 
    .suspended-sales-btn {
        display: flex;
        align-items: center;
        gap: 5px;
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 6px 12px;
        font-size: 14px;
        color: #495057;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .suspended-sales-btn:hover {
        background: #e9ecef;
        border-color: #ced4da;
    }
    */
    
    .suspended-label {
        font-weight: 500;
    }
    
    #suspended-count {
        background: #2c7be5;
        color: white;
        border-radius: 10px;
        padding: 2px 8px;
        font-size: 12px;
        font-weight: 600;
    }
</style>
<main class="pwa-container">
    <div class="pos-layout">
        <!-- Left Section - Search and Items -->
        <div class="pos-items">
            <div class="pos-header">
                <div class="search-filter">
                    <div class="top-bar">
                        <input type="text" id="search-items" class="search-input" placeholder="<?php echo $this->lang->line('sales_find_or_scan_item_or_receipt'); ?>" autofocus>
                        <?php 
                    if (count($stock_locations) > 1)
                    {
                        echo form_dropdown('stock_location', $stock_locations, $stock_location, array('id'=>'stock-location-select', 'class'=>'stock-location-select'));
                    }
                    ?>
                    </div>
                <div class="search-container">
                    <div id="search-results" class="search-results"></div>
                </div>
                
            </div>
            <!-- Items Grid/List will be populated here -->
            
        
        <!-- Right Section - Cart -->
        <div class="pos-cart">
            <div class="cart-header">
                <div class="cart-header-top">
                    <h3>Cart <span id="cart-count">0</span></h3>
                    <button id="suspended-sales-btn" class="suspended-sales-btn" title="View Suspended Sales">
                        <span class="suspended-label">Suspended:</span>
                        <span id="suspended-count">0</span>
                    </button>
                    
                </div>
            </div>
            <div class="cart-items" id="cart-items">
                <!-- Cart items will be populated here -->
                <div class="empty-cart">
                    <p>Your cart is empty</p>
                    <p>Search and add items to get started</p>
                </div>
            </div>
            <div class="cart-summary">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span id="cart-subtotal"><?php echo to_currency(0); ?></span>
                </div>
                <div class="summary-row">
                    <span><?php echo $this->config->item('default_tax_1_name') ?: 'Tax' ?> (<?php echo $this->config->item('default_tax_1_rate') ?: 0 ?>%):</span>
                    <span id="cart-tax"><?php echo to_currency(0); ?></span>
                </div>
                <div class="summary-row discount-row">
                    <div class="discount-input-container">
                        <input type="text" id="discount-amount" placeholder="0.00" class="discount-amount">
                        <select id="discount-type" class="discount-type">
                            <option value="fixed">TZS</option>
                            <option value="percent">%</option>
                        </select>
                        <button id="apply-discount" class="apply-discount">Apply</button>
                    </div>
                    <span id="discount-amount-display">-<?php echo to_currency(0); ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span id="cart-total"><?php echo to_currency(0); ?></span>
                </div>
                <div class="summary-row balance-due">
                    <span>Balance Due:</span>
                    <span id="balance-due"><?php echo to_currency(0); ?></span>
                </div>
                <div class="summary-row change-due" style="display: none;">
                    <span>Change Due:</span>
                    <span id="change-due"><?php echo to_currency(0); ?></span>
                </div>
                <div class="cart-actions">
                    <button id="cancel-sale-btn" class="action-btn cancel-btn">Cancel</button>
                    <button id="suspend-sale" class="action-btn suspend-btn">Suspend</button>
                    <button id="checkout-btn" class="action-btn checkout-btn" disabled>Checkout</button>
                </div>
                <button id="print-bill-btn" class="print-btn" style="display: none;">
                    <i class="fas fa-print"></i> Print Bill
                </button>
            </div>
        </div>
    </div>
    </div>
</main>

<!-- Cart Item Template -->
<template id="cart-item-template">
    <div class="cart-item" data-item-id="">
        <div class="cart-item-details">
            <div class="cart-item-name"></div>
            <div class="cart-item-price"></div>
        </div>
        <div class="cart-item-actions">
            <button class="qty-btn minus">-</button>
            <span class="qty">1</span>
            <button class="qty-btn plus">+</button>
            <button class="remove-btn">×</button>
        </div>
    </div>
</template>

<!-- Suspended Sales Modal -->
<div id="suspendedSalesModal" class="modal">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h3 class="modal-title">Suspended Sales</h3>
            <button class="close-btn" id="closeModal">&times;</button>
        </div>
        <div class="modal-body">
            <!-- Loading Indicator -->
            <div id="suspendedSalesLoading" class="text-center" style="display: none; padding: 2rem;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading suspended sales...</p>
            </div>
            
            <!-- Error Message -->
            <div id="suspendedSalesError" class="alert alert-danger" style="display: none; margin: 1rem 0;">
                <i class="fas fa-exclamation-circle"></i>
                <span class="error-message"></span>
            </div>
            
            <!-- Success Message -->
            <div id="suspendedSalesSuccess" class="alert alert-success" style="display: none; margin: 1rem 0;">
                <i class="fas fa-check-circle"></i>
                <span class="success-message"></span>
            </div>
            
            <!-- Sales List -->
            <div class="suspended-sales-list" id="suspendedSalesList">
                <div class="no-sales">
                    <i class="fas fa-receipt"></i>
                    <p>No suspended sales found</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.suspended-sales-list {
    padding: 10px 0;
    max-height: 60vh;
    overflow-y: auto;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 15px;
    margin-top: 15px;
}

.suspended-sale-item {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 15px;
    transition: all 0.2s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.suspended-sale-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    border-color: #c0c0c0;
}

.sale-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    padding-bottom: 8px;
    border-bottom: 1px solid #f0f0f0;
}

.sale-id {
    font-weight: 600;
    color: #333;
    font-size: 1.1em;
}

.sale-date {
    color: #666;
    font-size: 0.85em;
}

.sale-customer {
    font-weight: 500;
    margin: 8px 0;
    color: #444;
}

.sale-details {
    display: flex;
    justify-content: space-between;
    margin: 10px 0;
    /*padding: 8px 0;
    border-top: 1px dashed #eee;
    border-bottom: 1px dashed #eee;*/
}

.sale-item-count {
    color: #666;
    font-size: 0.9em;
}

.sale-total {
    font-weight: 600;
    color: #2c7be5;
}

.sale-actions {
    display: flex;
    gap: 8px;
    margin-top: 12px;
}

.btn-restore, .btn-delete {
    flex: 1;
    padding: 8px 12px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.9em;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.2s;
}

.btn-restore {
    background-color: #2c7be5;
    color: white;
}

.btn-restore:hover {
    background-color: #1a68d1;
}

.btn-delete {
    background-color: #f8f9fa;
    color: #dc3545;
    border: 1px solid #dc3545;
}

.btn-delete:hover {
    background-color: #f1f1f1;
}

.no-sales {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
    text-align: center;
    color: #6c757d;
    grid-column: 1 / -1;
}

.no-sales i {
    font-size: 2.5em;
    margin-bottom: 15px;
    color: #dee2e6;
}

.no-sales p {
    margin: 0;
    font-size: 1.1em;
}

/* Loading spinner */
.spinner-border {
    display: inline-block;
    width: 2rem;
    height: 2rem;
    vertical-align: text-bottom;
    border: 0.25em solid currentColor;
    border-right-color: transparent;
    border-radius: 50%;
    animation: spinner-border .75s linear infinite;
}

@keyframes spinner-border {
    to { transform: rotate(360deg); }
}

/* Alert styles */
.alert {
    position: relative;
    padding: 0.75rem 1.25rem;
    margin-bottom: 1rem;
    border: 1px solid transparent;
    border-radius: 0.25rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-danger {
    color: #721c24;
    background-color: #f8d7da;
    border-color: #f5c6cb;
}

.alert-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
}

.suspended-sale-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 12px;
    padding: 8px;
    position: relative;
    border-left: 2px solid #4CAF50;
}

.sale-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    padding-bottom: 8px;
    border-bottom: 1px solid #eee;
}

.sale-id {
    font-weight: bold;
    color: #333;
    font-size: 1.1em;
}

.sale-date {
    color: #666;
    font-size: 0.9em;
}

.sale-details {
    margin: 10px 0;
}

.sale-detail-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 6px;
    font-size: 0.95em;
}

.sale-detail-label {
    color: #666;
    margin-right: 10px;
}

.sale-detail-value {
    font-weight: 500;
    color: #333;
}

.sale-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #eee;
}

.sale-total {
    font-weight: bold;
    color: #2c3e50;
    font-size: 1.1em;
    margin: 0;
}

.sale-actions {
    display: flex;
    gap: 10px;
}

.restore-btn {
    background-color: #4CAF50;
    color: white;
}

.delete-btn {
    background-color: #f44336;
    color: white;
}

.action-btn:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

.no-sales {
    text-align: center;
    padding: 40px 20px;
    color: #666;
}

.no-sales i {
    font-size: 3em;
    color: #ddd;
    margin-bottom: 15px;
    display: block;
}

.no-sales p {
    margin: 0;
    font-size: 1.1em;
}
</style>

<!-- Cancel Sale Confirmation Modal -->
<div id="cancelConfirmModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Confirm Cancellation</h3>
            <button class="close-btn" id="closeCancelModal">&times;</button>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to cancel this sale? This will remove all items from the cart.</p>
            <div class="modal-actions">
                <button id="confirm-cancel" class="action-btn cancel-btn">Yes, Cancel Sale</button>
                <button id="cancel-cancel" class="action-btn">No, Keep Items</button>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div id="payment-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Amount Due: <span id="amount-due">0.00</span></h3>
            <span class="close-modal">&times;</span>
        </div>
        <div class="divider"></div>
        
        <div class="modal-body">
            <div class="amount-due-container">
                <div class="form-group">
                    <label for="payment-type"><?php echo $this->lang->line('sales_payment'); ?></label>
                    <select id="payment-type" class="form-control">
                        <?php 
                        $payment_options = get_payment_options();
                        foreach($payment_options as $key => $value): ?>
                            <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="tendered-amount">Amount Tendered</label>
                    <input type="number" id="tendered-amount" class="form-control" step="0.01" min="0">
                </div>
                
                <div class="amount-row amount-due-info">
                    <span id="due-label">Balance Due:</span>
                    <span id="due-amount">0.00</span>
                </div>
            </div>
        </div>
        
        <div class="modal-actions">
            <button id="cancel-payment" class="btn-cancel">
                <i class="fas fa-times"></i> Cancel
            </button>
            <button id="process-payment" class="btn-primary">
                <i class="fas fa-check"></i> Process Payment
            </button>
        </div>
    </div>
</div>

<?php $this->load->view("pwa/partial/footer"); ?>

<script>
// Cart state
const CURRENCY = '<?php echo $this->config->item('currency_symbol') ?: 'TZS'; ?>';
const TAX_RATE = <?php echo $this->config->item('default_tax_1_rate') ?: 0; ?> / 100;
const TAX_INCLUDED = <?php echo $this->config->item('tax_included') ? 'true' : 'false'; ?>;
const cancelSaleBtn = document.getElementById('cancel-sale-btn');
const base_url = '<?php echo base_url(); ?>';
const csrf_token_name = '<?php echo $this->security->get_csrf_token_name(); ?>';
const csrf_token = '<?php echo $this->security->get_csrf_hash(); ?>';
const itemSearch = document.getElementById('search-items');
const searchResults = document.getElementById('search-results');
const cartItemsContainer = document.getElementById('cart-items');
const cartCount = document.getElementById('cart-count');
const cartSubtotal = document.getElementById('cart-subtotal');
const cartTax = document.getElementById('cart-tax');
const cartTotal = document.getElementById('cart-total');
const checkoutBtn = document.getElementById('checkout-btn');
const suspendSaleBtn = document.getElementById('suspend-sale');
const cartItemTemplate = document.getElementById('cart-item-template');
const suspendedSalesBtn = document.getElementById('suspended-sales-btn');
const modal = document.getElementById('suspendedSalesModal');
const closeBtn = document.getElementById('closeModal');
const cancelModal = document.getElementById('cancelConfirmModal');
const closeCancelModal = document.getElementById('closeCancelModal');
const confirmCancelBtn = document.getElementById('confirm-cancel');
const cancelCancelBtn = document.getElementById('cancel-cancel');
const discountDisplay = document.getElementById('discount-amount-display');
// Handle discount application
const applyDiscountBtn = document.getElementById('apply-discount');
let discountAmountInput = document.getElementById('discount-amount');
let discountTypeSelect = document.getElementById('discount-type');
    // State
    let cart = [];
    let suspendedSales = [];
    let discount = { amount: 0, type: 'fixed' };
    let searchTimeout;
    let subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

    document.addEventListener('DOMContentLoaded', function() {
    // DOM Elements
       
    /*
    // Initialize suspended sales from localStorage if available
    try {
        const savedSales = localStorage.getItem('suspendedSales');
        suspendedSales = savedSales ? JSON.parse(savedSales) : [];
    } catch (e) {
        console.error('Error loading suspended sales:', e);
        suspendedSales = [];
    }
    */
});
    
    // Function to restore a suspended sale
    function restoreSuspendedSale(saleId) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '<?php echo $this->security->get_csrf_hash(); ?>';
        const csrfTokenName = '<?php echo $this->security->get_csrf_token_name(); ?>';
        
        // Store the saleId in a variable accessible to other functions
        window.currentSaleId = saleId;
        
        // Show loading state
        const loadingIndicator = document.getElementById('loading-indicator');
        if (loadingIndicator) loadingIndicator.style.display = 'block';
        
        // Try to find sale in localStorage first
        let sale = suspendedSales.find(s => s.id === saleId);
        
        // If not found in localStorage, try to restore from database
        if (!sale) {
            // Create form data
            const formData = new FormData();
            formData.append('sale_id', saleId);
            formData.append(csrfTokenName, csrfToken);
            
            // Make AJAX call to restore from database
            fetch(base_url + 'pwa_sales/restore_suspended_sale', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    return response.text().then(text => {
                        try {
                            const json = JSON.parse(text);
                            throw new Error(json.message || 'Failed to restore sale');
                        } catch (e) {
                            throw new Error(text || 'Failed to restore sale');
                        }
                    });
                }
                return response.json();
            })
            .then(result => {
                // Update the current sale ID with the one from the response if available
                if (result.sale_id) {
                    window.currentSaleId = result.sale_id;
                }
                
                // Process the restored sale
                const currentSaleId = processRestoredSale(result, saleId);
                
                // When suspending again, pass the existing sale_id
                if (suspendSaleBtn) {
                    suspendSaleBtn.addEventListener('click', function(e) {
                        e.stopPropagation(); // Prevent any parent click handlers
                        suspendCurrentSale(currentSaleId);
                    }, { once: true });
                }
            })
            .catch(error => {
                console.error('Error restoring sale:', error);
                showToast('Failed to restore sale: ' + (error.message || 'Unknown error'), 'error');
            })
            .finally(() => {
                if (loadingIndicator) loadingIndicator.style.display = 'none';
            });
        } else {
            // Restore from localStorage
            try {
                cart = Array.isArray(sale.items) ? JSON.parse(JSON.stringify(sale.items)) : [];
                
                // Update discount if exists
                if (sale.discount) {
                    discount = { 
                        amount: parseFloat(sale.discount.amount || 0),
                        type: sale.discount.type || 'fixed'
                    };
                } else {
                    discount = { amount: 0, type: 'fixed' };
                }
                
                // Process the restored sale
                processRestoredSale(sale, saleId);
            } catch (error) {
                console.error('Error processing local sale:', error);
                showToast('Failed to restore sale from local storage', 'error');
                if (loadingIndicator) loadingIndicator.style.display = 'none';
            }
        }
    }
    
    // Helper function to handle common restore logic
    function processRestoredSale(saleData, saleId) {
        try {
            // If we have items in the response, update the cart
            if (saleData.items && Array.isArray(saleData.items)) {
                cart = saleData.items.map(item => ({
                    id: item.item_id || item.id,
                    name: item.name || item.description || '',
                    price: parseFloat(item.item_unit_price || item.price || 0),
                    quantity: parseFloat(item.quantity_purchased || item.quantity || 1),
                    discount: parseFloat(item.discount_percent || item.discount || 0),
                    serialnumber: item.serialnumber || '',
                    description: item.description || '',
                    item_number: item.item_number || '',
                    item_location: item.item_location || 'store',
                    print_option: item.print_option || 0
                }));
            }
    
            // Update discount if exists in the response
            console.log('Restored sale data:', saleData);
            console.log('Sale info discount amount:', saleData.sale_info?.discount_amount);
            console.log('Sale info discount type:', saleData.sale_info?.discount_type);
            console.log('Direct discount:', saleData.discount);
            
            // Check if we have a discount amount (either from sale_info or direct)
            discountAmount = saleData.sale_info?.discount_amount !== 0.00 
                ? saleData.sale_info.discount_amount
                : saleData.discount?.amount || 0;
            
            discountType = saleData.sale_info?.discount_type !== null 
                ? (saleData.sale_info.discount_type === 1 ? 'percent' : 'fixed')
                : saleData.discount?.type || 'fixed';
            
            discount = {
                amount: parseFloat(discountAmount || 0),
                type: discountType
            };
            
            console.log('Final discount:', discount);
            console.log('Discount amount:', discount.amount);
            console.log('Discount type:', discount.type);
    
            // Update discount input fields
            if (discountAmountInput) {
                discountAmountInput.value = discount.amount || '';
            }
            if (discountTypeSelect) {
                // Convert type to match select options
                discountTypeSelect.value = discount.type === 'fixed' ? 'fixed' : 'percent';
            }
            
            // Calculate subtotal first
            subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            
            // Update discount display
            if (discountDisplay) {
                const currencySymbol = CURRENCY || 'TZS';
                discountAmount = calculateDiscount(subtotal);
                console.log('Calculated discount amount:', discountAmount);
                console.log('Discount type:', discount.type);
                console.log('Subtotal:', subtotal);
                
                discountDisplay.textContent = discountAmount > 0 
                    ? `-${new Intl.NumberFormat('en-US', {
                        style: 'currency',
                        currency: currencySymbol,
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(discountAmount)}`
                    : '-0.00';
            }
    
            // Calculate totals first
            discountAmount = calculateDiscount(subtotal);
            const subtotalAfterDiscount = subtotal - discountAmount;
            const tax = calculateTaxAmount(subtotalAfterDiscount);
            const total = subtotalAfterDiscount + tax;
            
            // Update the cart UI with the restored discount
            updateCart();

            // Update display elements
            cartSubtotal.textContent = new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: CURRENCY || 'TZS',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(subtotalAfterDiscount);
            
            cartTax.textContent = new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: CURRENCY || 'TZS',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(tax);
            
            cartTotal.textContent = new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: CURRENCY || 'TZS',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(total);
            
            // Remove from suspended sales
            suspendedSales = suspendedSales.filter(s => s.id !== saleId);
            try {
                localStorage.setItem('suspendedSales', JSON.stringify(suspendedSales));
            } catch (e) {
                console.error('Error updating localStorage:', e);
            }
            
            // Update suspended sales list
            if (typeof renderSuspendedSales === 'function') {
                renderSuspendedSales();
            }
            //updateSuspendedCounter();
            
            // Close the modal
            const modal = document.getElementById('suspendedSalesModal');
            if (modal) modal.style.display = 'none';
            
            // Show success message
            showToast('Sale restored successfully');

            // Update suspended sales count
            const suspendedCount = document.getElementById('suspended-count');
                if (suspendedCount) {
                    const count = parseInt(suspendedCount.textContent) || 0;
                    suspendedCount.textContent = count - 1;
                }
            
            // Force UI update
            setTimeout(() => {
                updateCart();
                renderCartItems();
            }, 100);
            
            return saleId;
        } catch (error) {
            console.error('Error processing restored sale:', error);
            showToast('Failed to process restored sale', 'error');
            throw error;
        }
    }

    // Initialize search functionality
    function initSearch() {
        console.log('Initializing search...');
        
        if (!itemSearch) {
            console.error('Search input element not found');
            return;
        }
        
        if (!searchResults) {
            console.error('Search results container not found');
            return;
        }
        
        console.log('Adding input event listener to search field');
        
        // Handle item search input
        itemSearch.addEventListener('input', function() {
            try {
                console.log('Search input changed');
                clearTimeout(searchTimeout);
                const searchTerm = this.value.trim();
                
                console.log('Search term:', searchTerm);
                
                if (searchTerm.length >= 2) { // Only search after 2 characters
                    console.log('Searching for:', searchTerm);
                    searchTimeout = setTimeout(() => {
                      async function searchItems(searchValue) {
                    if (!searchValue) return [];
                    
                    try {
                        const stockLocation = document.getElementById('stock-location-select');
                        const locationId = stockLocation ? stockLocation.value : '';
                        
                        const response = await fetch(`<?php echo site_url('sales/item_search'); ?>?term=${encodeURIComponent(searchValue)}&location_id=${encodeURIComponent(locationId)}`);
                        if (!response.ok) throw new Error('Network response was not ok');
                        const suggestions = await response.json();
                        return suggestions;
                    } catch (error) {
                        console.error('Error searching items:', error);
                        return [];
                    }
                }
                searchItems(searchTerm).then(items => {
                    displaySearchResults(items);
                });
                    }, 300); // 300ms debounce
                } else {
                    console.log('Clearing search results');
                    searchResults.innerHTML = '';
                    searchResults.style.display = 'none';
                }
            } catch (error) {
                console.error('Error in search input handler:', error);
            }
        });
        
        console.log('Search initialization complete');
    }

    // Search items via AJAX
    function searchItems(term) {
        console.log('Searching items for term:', term);
        
        if (!term) {
            console.error('No search term provided');
            return;
        }
        
        try {
            const url = new URL("<?php echo site_url('sales/item_search'); ?>");
            url.searchParams.append('term', term);
            
            console.log('Fetching from URL:', url.toString());
            
            fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
            .then(response => {
                console.log('Search response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(items => {
                console.log('Search results:', items);
                displaySearchResults(Array.isArray(items) ? items : []);
            })
            .catch(error => {
                console.error('Search error:', error);
                if (searchResults) {
                    searchResults.innerHTML = '<div class="search-item no-results">Error loading search results</div>';
                    searchResults.style.display = 'block';
                }
            });
        } catch (error) {
            console.error('Error in searchItems:', error);
            if (searchResults) {
                searchResults.innerHTML = '<div class="search-item no-results">Error processing search</div>';
                searchResults.style.display = 'block';
            }
        }
    }
    

    async function displaySearchResults(items) {
        searchResults.innerHTML = '';
        
        if (items.length === 0) {
            const noResults = document.createElement('div');
            noResults.className = 'search-item no-results';
            noResults.textContent = "<?php echo $this->lang->line('sales_no_items_found'); ?>";
            searchResults.appendChild(noResults);
            searchResults.style.display = 'block';
            return;
        }

        // Fetch detailed item information
        try {
            const itemDataPromises = items.map(async item => {
                try {
                    const stockLocation = document.getElementById('stock-location-select');
                    const locationId = stockLocation ? stockLocation.value : '';
                    
                    // First get the base item details without location
                    const baseResponse = await fetch(`<?php echo site_url('sales/get_item_details?item_id='); ?>${item.value}`);
                    if (!baseResponse.ok) throw new Error('Network response was not ok');
                    
                    const baseData = await baseResponse.json();
                    if (!baseData.success || !baseData.item) {
                        console.log('Base item not found:', baseData);
                        return null;
                    }
                    
                    // Now get the quantity for the specific location
                    let quantity = 0;
                    if (locationId) {
                        const quantityResponse = await fetch(`<?php echo site_url('sales/get_item_quantity?item_id='); ?>${item.value}&location_id=${encodeURIComponent(locationId)}`);
                        if (quantityResponse.ok) {
                            const quantityData = await quantityResponse.json();
                            quantity = quantityData.quantity || 0;
                        }
                    }
                    
                    // Merge the base item data with the location-specific quantity
                    const itemData = {
                        ...baseData.item,
                        quantity: quantity
                    };
                    
                    return {
                        id: item.value,
                        details: itemData
                    };
                } catch (error) {
                    console.error('Error fetching item details:', error);
                    return null;
                }
            });

            const itemDataArray = await Promise.all(itemDataPromises);
            
            // Process each item
            for (const itemData of itemDataArray) {
                if (!itemData || !itemData.details) continue;
                
                const item = itemData.details;
                const quantity = item.quantity || 0;
                
                // Create item element
                const itemElement = document.createElement('div');
                itemElement.className = 'search-item';
                itemElement.dataset.itemId = itemData.id;
                
                // Format price as currency - using server's default settings
                const formattedPrice = new Intl.NumberFormat('en-US', {
                    style: 'currency',
                    currency: '<?php echo $this->config->item('currency') ?: 'TZS'; ?>',
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(parseFloat(item.unit_price) || 0);
                
                // Create quantity badge
                const quantityBadge = quantity > 0 
                    ? `<span class="quantity-badge">${Math.floor(quantity)} in stock</span>`
                    : '<span class="out-of-stock-badge">Out of Stock</span>';
                
                // Create attribute badges HTML with quantity
                const attributes = Array.isArray(item.attributes) 
                    ? [...new Map(item.attributes
                        .filter(attr => attr.attribute_value)
                        .map(attr => [attr.definition_id, attr.attribute_value])
                    ).values()]
                    : [];
                
                const attributesHTML = `
                    <div class="attributes">
                        ${attributes.map(attr => 
                            `<span class="attribute-badge">${attr}</span>`
                        ).join('')}
                        ${quantityBadge}
                    </div>`;
                
                itemElement.innerHTML = `
                    <div class="item-info">
                        <div class="name">${item.name}</div>
                        ${attributes.length > 0 || quantity > 0 ? attributesHTML : ''}
                    </div>
                    <div class="details">
                        <span class="item-number">${item.item_number || ''}</span>
                        <span class="price">${formattedPrice}</span>
                    </div>`;
                
                itemElement.addEventListener('click', function() {
                    addToCart({
                        id: itemData.id,
                        name: item.name,
                        price: parseFloat(item.unit_price) || 0,
                        quantity: 1
                    });
                });
    
                searchResults.appendChild(itemElement);
            }
            
            searchResults.style.display = 'block';
        } catch (error) {
            console.error('Error processing items:', error);
            searchResults.innerHTML = '<div class="search-item no-results">Error loading item details</div>';
            searchResults.style.display = 'block';
        }
    }

    // Print Bill Function
    async function printBill() {
        try {
            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '<?php echo $this->security->get_csrf_hash(); ?>';
            const csrfTokenName = '<?php echo $this->security->get_csrf_token_name(); ?>';

            // Prepare the print data
            const printData = {
                items: cart,
                subtotal: calculateSubtotal(),
                tax: calculateTax(),
                total: calculateTotal(),
                change_due: calculateChangeDue(),
                payment_type: paymentType,
                payment_amount: paymentAmount
            };

            // Send print request to server
            const response = await fetch('<?php echo site_url("pwa_sales/print_bill"); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    [csrfTokenName]: csrfToken,
                    print_data: printData
                })
            });

            const result = await response.json();
            
            if (result.success) {
                showToast('Bill printed successfully');
            } else {
                showToast('Failed to print bill', 'error');
            }
        } catch (error) {
            console.error('Error printing bill:', error);
            showToast('Error printing bill', 'error');
        }
    }

    // Cart Functions
    // Clear the cart and reset all related UI elements
    function clearCart() {
        cart = [];
        window.currentSaleId = null;
        updateCart(); // Changed from renderCart() to updateCart()
        
        // Reset any related form fields
        if (discountAmountInput) discountAmountInput.value = '';
        if (discountTypeSelect) discountTypeSelect.value = 'percentage';
        
        // Close any open modals
        if (paymentModal) paymentModal.style.display = 'none';
        if (cancelModal) cancelModal.style.display = 'none';
        
        // Reset payment form if it exists
        if (tenderedAmount) tenderedAmount.value = '';
        
        // Dispatch a custom event if other parts of the app need to know
        document.dispatchEvent(new Event('cartCleared'));
    }
    
    function addToCart(item) {
        const existingItem = cart.find(cartItem => cartItem.id === item.id);
        
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({...item});
        }
        
        updateCart();
        // Close search results if open
        searchResults.innerHTML = '';
        searchResults.style.display = 'none';
        itemSearch.value = '';
        itemSearch.focus();
    }
    
    function removeFromCart(itemId) {
        cart = cart.filter(item => item.id !== itemId);
        updateCart();
    }
    
    function updateQuantity(itemId, change) {
        const item = cart.find(item => item.id === itemId);
        if (item) {
            item.quantity += change;
            if (item.quantity <= 0) {
                removeFromCart(itemId);
            } else {
                updateCart();
            }
        }
    }
    
    function calculateDiscount(subtotal) {
        if (discount.amount <= 0) return 0;
        
        if (discount.type === 'percent') {
            return (subtotal * discount.amount) / 100;
        } else {
            // For fixed amount, ensure discount doesn't exceed subtotal
            return Math.min(discount.amount, subtotal);
        }
    }
    
    function updateCart() {
        // Update cart count
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        cartCount.textContent = totalItems;
        
        // Show/hide print button
        const printBtn = document.getElementById('print-bill-btn');
        printBtn.style.display = totalItems > 0 ? 'block' : 'none';
        
        // Calculate totals
        subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const tax = calculateTaxAmount(subtotal);
        const displaySubtotal = calculateDisplaySubtotal(subtotal);
        discountAmount = calculateDiscount(displaySubtotal);
        const total = TAX_INCLUDED ? subtotal - discountAmount : displaySubtotal + tax - discountAmount;
        
        // Update UI
        cartSubtotal.textContent = formatCurrency(displaySubtotal);
        cartTax.textContent = formatCurrency(tax);
        
        // Update discount display
        //const discountDisplay = document.getElementById('discount-amount-display');
        if (discountAmount > 0) {
            discountDisplay.textContent = '-' + formatCurrency(discountAmount);
            discountDisplay.style.display = 'inline';
        } else {
            discountDisplay.style.display = 'none';
        }
        
        cartTotal.textContent = formatCurrency(total);
        
        // Toggle checkout button
        checkoutBtn.disabled = totalItems === 0;
        
        // Render cart items
        renderCartItems();
    }
    
    function renderCartItems() {
        const emptyCart = document.querySelector('.empty-cart');
        
        if (cart.length === 0) {
            cartItemsContainer.innerHTML = `
                <div class="empty-cart">
                    <p>Your cart is empty</p>
                    <p>Search and add items to get started</p>
                </div>`;
            return;
        }
        
        // Clear existing items
        cartItemsContainer.innerHTML = '';
        
        // Add each item to cart
        cart.forEach(item => {
            const itemElement = cartItemTemplate.content.cloneNode(true);
            const cartItem = itemElement.querySelector('.cart-item');
            
            cartItem.dataset.itemId = item.id;
            cartItem.querySelector('.cart-item-name').textContent = item.name;
            cartItem.querySelector('.cart-item-price').textContent = formatCurrency(item.price * item.quantity);
            cartItem.querySelector('.qty').textContent = item.quantity;
            
            // Add event listeners
            cartItem.querySelector('.minus').addEventListener('click', () => updateQuantity(item.id, -1));
            cartItem.querySelector('.plus').addEventListener('click', () => updateQuantity(item.id, 1));
            cartItem.querySelector('.remove-btn').addEventListener('click', () => removeFromCart(item.id));
            
            cartItemsContainer.appendChild(itemElement);
        });
    }
    
    function formatCurrency(amount) {
        return CURRENCY + ' ' + amount.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
    }
    
    // Calculate tax amount based on inclusion mode
    function calculateTaxAmount(subtotal) {
        if (TAX_INCLUDED) {
            return subtotal - (subtotal / (1 + TAX_RATE));
        }
        return subtotal * TAX_RATE;
    }

    // Calculate display subtotal based on tax mode
    function calculateDisplaySubtotal(subtotal) {
        return TAX_INCLUDED ? subtotal - calculateTaxAmount(subtotal) : subtotal;
    }
    
    applyDiscountBtn.addEventListener('click', function() {
        const amount = parseFloat(discountAmountInput.value) || 0;
        const type = discountTypeSelect.value;
        
        if (amount < 0) {
            alert('Discount amount cannot be negative');
            return;
        }
        
        if (type === 'percent' && (amount < 0 || amount > 100)) {
            alert('Percentage discount must be between 0 and 100');
            return;
        }
        
        discount = { amount, type };
        updateCart();
        
        // Clear the input after applying
        if (amount > 0) {
            discountAmountInput.value = '';
        }
    });
    
    // Allow pressing Enter in discount input to apply
    discountAmountInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            applyDiscountBtn.click();
        }
    });
    
    // Load suspended sales on page load
    loadSuspendedSales();
    
    // Update suspended sales count in the UI
    function updateSuspendedSalesCount() {
        const countElement = document.getElementById('suspended-count');
        if (countElement) {
            countElement.textContent = suspendedSales ? suspendedSales.length : 0;
        }
    }

    // Update suspended sales counter
    function updateSuspendedCounter() {
        const counter = document.getElementById('suspended-count');
        if (!counter) return;
        
        const count = suspendedSales ? suspendedSales.length : 0;
        counter.textContent = count;
        counter.setAttribute('data-count', count);
        
        // Show/hide counter and button based on count
        counter.style.display = count > 0 ? 'flex' : 'none';
        const suspendedBtn = document.getElementById('suspended-sales-btn');
        if (suspendedBtn) {
            suspendedBtn.style.display = count > 0 ? 'flex' : 'none';
        }
    }

    async function loadSuspendedSales() {
    const loadingIndicator = document.getElementById('suspendedSalesLoading');
    const errorDisplay = document.getElementById('suspendedSalesError');
    const salesList = document.getElementById('suspendedSalesList');
    
    try {
        // Show loading state
        if (loadingIndicator) loadingIndicator.style.display = 'block';
        if (errorDisplay) errorDisplay.style.display = 'none';
        if (salesList) salesList.innerHTML = '';

        // Make the API call
        const response = await fetch('<?php echo site_url("pwa_sales/get_suspended_sales"); ?>', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            credentials: 'same-origin'
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();
        
        if (data.success && data.sales) {
            suspendedSales = data.sales;
            // Save to localStorage for offline access
            try {
                localStorage.setItem('suspendedSales', JSON.stringify(suspendedSales));
            } catch (e) {
                console.warn('Could not save to localStorage:', e);
            }
            renderSuspendedSales(data.sales);
        } else {
            throw new Error(data.message || 'Failed to load suspended sales');
        }
    } catch (error) {
        console.error('Error loading suspended sales:', error);
        if (errorDisplay) {
            errorDisplay.textContent = 'Failed to load suspended sales. ' + (error.message || 'Please try again.');
            errorDisplay.style.display = 'block';
        }
        // Fall back to localStorage if available
        try {
            const savedSales = localStorage.getItem('suspendedSales');
            if (savedSales) {
                suspendedSales = JSON.parse(savedSales);
                renderSuspendedSales(suspendedSales);
                return;
            }
        } catch (e) {
            console.error('Error loading from localStorage:', e);
        }
    } finally {
        if (loadingIndicator) loadingIndicator.style.display = 'none';
    }
}
    
    // Delete a suspended sale
    async function deleteSuspendedSale(saleId) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '<?php echo $this->security->get_csrf_hash(); ?>';
        const csrfTokenName = '<?php echo $this->security->get_csrf_token_name(); ?>';
        
        try {
            const response = await fetch(base_url + 'pwa_sales/delete_suspended_sale', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    [csrfTokenName]: csrfToken,
                    sale_id: saleId
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                showToast('Suspended sale deleted successfully');
                // Remove from local array
                suspendedSales = suspendedSales.filter(sale => (sale.sale_id || sale.id) !== saleId);
                // Update UI
                renderSuspendedSales();
                updateSuspendedCounter();
            } else {
                throw new Error(data.message || 'Failed to delete suspended sale');
            }
        } catch (error) {
            console.error('Error deleting suspended sale:', error);
            showToast('Error: ' + (error.message || 'Failed to delete suspended sale'));
        }
    }
    
    // Helper function to format numbers with commas
    function formatNumberWithCommas(number) {
        // Convert to string, split at decimal point
        const parts = number.toString().split('.');
        // Add commas to the integer part
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        // Join back with decimal point if there was one
        return parts.join('.');
    }

    // Render suspended sales in the modal
    function renderSuspendedSales() {
        const suspendedSalesList = document.getElementById('suspendedSalesList');
        const noSalesElement = suspendedSalesList?.querySelector('.no-sales');
        
        if (!suspendedSalesList) return;
        
        if (!suspendedSales || suspendedSales.length === 0) {
            if (noSalesElement) {
                noSalesElement.style.display = 'flex';
            } else {
                suspendedSalesList.innerHTML = `
                    <div class="no-sales">
                        <i class="fas fa-receipt"></i>
                        <p>No suspended sales found</p>
                    </div>`;
            }
            return;
        }
        
        // Hide the no-sales message if it exists
        if (noSalesElement) {
            noSalesElement.style.display = 'none';
        }
        
        // Sort by most recent first
        const sortedSales = [...suspendedSales].sort((a, b) => 
            new Date(b.sale_time || b.timestamp) - new Date(a.sale_time || a.timestamp)
        );
        
        // Clear existing content except the no-sales message
        suspendedSalesList.innerHTML = '';
        
        sortedSales.forEach(sale => {
            const saleElement = document.createElement('div');
            saleElement.className = 'suspended-sale-item';
            
            const itemCount = sale.items ? 
                (Array.isArray(sale.items) ? 
                    sale.items.reduce((sum, item) => sum + (parseInt(item.quantity) || 1), 0) : 
                    (sale.total_quantity || 0)) : 
                (sale.total_quantity || 0);
                
            const total = parseFloat(sale.total || 0);
            const formattedTotal = CURRENCY + ' ' + formatNumberWithCommas(total.toFixed(2));
            const date = sale.sale_time ? new Date(sale.sale_time) : (sale.timestamp ? new Date(sale.timestamp) : new Date());
            const formattedDate = formatDate(date);
            
            saleElement.innerHTML = `
                <div class="sale-header">
                    <span class="sale-id">Sale #${sale.sale_id || sale.id || 'N/A'}</span>
                    <span class="sale-date">${formattedDate}</span>
                </div>
                <div class="sale-customer">
                    ${sale.customer_name || 'Walk-in Customer'}
                </div>
                <div class="sale-details">
                    <span class="sale-item-count">${itemCount} ${itemCount === 1 ? 'item' : 'items'}</span>
                    <span class="sale-total">${formattedTotal}</span>
                </div>
                <div class="sale-actions">
                    <button class="btn-restore restore-sale" data-sale-id="${sale.sale_id || sale.id}">
                        <i class="fas fa-undo"></i> Restore
                    </button>
                    <button class="btn-delete delete-sale" data-sale-id="${sale.sale_id || sale.id}">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>`;
                
            suspendedSalesList.appendChild(saleElement);
        });
        
        // Add event listeners to all restore buttons
        document.querySelectorAll('.restore-sale').forEach(button => {
            button.addEventListener('click', function() {
                const saleId = this.getAttribute('data-sale-id');
                if (saleId) {
                    restoreSuspendedSale(saleId);
                }
            });
        });
    }

    // Close modals when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
        if (event.target === cancelModal) {
            cancelModal.style.display = 'none';
        }
    });

    // Close cancel confirmation modal
    closeCancelModal.addEventListener('click', function() {
        cancelModal.style.display = 'none';
    });

    // Cancel button click handler
    cancelSaleBtn.addEventListener('click', function() {
        if (cart.length > 0) {
            cancelModal.style.display = 'block';
        } else {
            clearCart();
        }
    });

    // Confirm cancel sale
    confirmCancelBtn.addEventListener('click', async function() {
        try {
            // Get the current sale ID from the cart or session
            const saleId = await getCurrentSaleId();
            
            if (!saleId) {
                //throw new Error('No active sale found');
                clearCart();
            }
    
            // Call cancelSale and wait for it to complete
            const result = await cancelSale(saleId);
            
            // Only clear cart and show success message if cancellation was successful
            if (result && result.success) {
                clearCart();
                // Store the success message in sessionStorage before reload
                sessionStorage.setItem('showToastAfterReload', 'Sale has been cancelled');
                // Reload the page
                window.location.reload();
            }
        } catch (error) {
            console.error('Error in cancel confirmation:', error);
            showToast('Failed to cancel sale: ' + error.message, 'error');
        } finally {
            // Always hide the modal
            cancelModal.style.display = 'none';
        }
    });
    
    // Helper function to get current sale ID
    async function getCurrentSaleId() {
        // First check if we have a current sale ID from restoration
        if (window.currentSaleId) {
            return window.currentSaleId;
        }
        
        // Then check if we have a sale in the cart
        if (cart && cart.length > 0) {
            // If cart has items, try to get the sale_id from the first item
            return cart[0].sale_id || null;
        }
        
        // Finally, check session via API
        try {
            const response = await fetch(base_url + 'pwa_sales/get_current_sale_id', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            });
            
            if (response.ok) {
                const data = await response.json();
                return data.sale_id || null;
            }
        } catch (error) {
            console.error('Error getting current sale ID:', error);
        }
        
        return null;
    }

    // Close cancel confirmation without clearing cart
    cancelCancelBtn.addEventListener('click', function() {
        cancelModal.style.display = 'none';
    });


    /**
     * Cancel a sale
     * @param {string} saleId - The ID of the sale to cancel
     * @returns {Promise<Object>} The result of the cancellation
     */
    async function cancelSale(saleId) {
        try {
            console.log('Starting sale cancellation for ID:', saleId);
            
            // If there's no sale ID but we have items in cart, just clear the cart
            if ((!saleId || saleId === 'undefined') && cart && cart.length > 0) {
                console.log('No sale ID but cart has items, clearing cart');
                clearCart();
                showToast('Cart has been cleared', 'success');
                return { success: true, message: 'Cart cleared' };
            }
    
            if (!saleId) {
                console.log('No sale ID and no items in cart');
                return { success: false, message: 'No sale to cancel' };
            }
    
            // Get CSRF token from global variables
            const csrfToken = window.csrfToken;
            const csrfName = window.csrfTokenName;
            
            if (!csrfToken || !csrfName) {
                console.error('CSRF token or token name is missing');
                throw new Error('Security token is missing. Please refresh the page and try again.');
            }
            
            console.log('Using CSRF token from global variables');
            
            // Create form data with sale ID and CSRF token
            const formData = new FormData();
            formData.append('sale_id', saleId);
            formData.append(csrfName, csrfToken);
            
            // Prepare headers
            const headers = {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Cache-Control': 'no-cache',
                'Pragma': 'no-cache',
                'X-CSRF-TOKEN': csrfToken
            };
            
            console.log('Sending cancel request with headers:', headers);
            
            // Make the request
            const response = await fetch(base_url + 'pwa_sales/cancel_pwa', {
                method: 'POST',
                headers: headers,
                body: formData,
                credentials: 'same-origin', // Important for sending cookies
                cache: 'no-store'
            });
    
            console.log('Response status:', response.status);
            const responseText = await response.text();
            
            // Try to parse JSON response
            let result;
            try {
                result = JSON.parse(responseText);
                console.log('Parsed response:', result);
                
                // Update CSRF token if returned in response
                if (result.csrf_token) {
                    console.log('Updating CSRF token from response');
                    // Update global CSRF token
                    window.csrfToken = result.csrf_token;
                    // Also save to cookie
                    document.cookie = `${csrfName}=${result.csrf_token}; path=/`;
                    console.log('CSRF token updated successfully');
                }
                
                // Handle CSRF token refresh
                if (result.requires_refresh) {
                    console.log('Server requested page refresh for CSRF token');
                    showToast('Refreshing page to update session...', 'info');
                    setTimeout(() => window.location.reload(), 1000);
                    return;
                }
                
                // If we got here but there's an error, throw it
                if (!result.success) {
                    throw new Error(result.message || 'Failed to cancel sale');
                }
                
            } catch (e) {
                console.error('Failed to parse JSON response:', e);
                console.error('Response content type:', response.headers.get('content-type'));
                console.error('Response text start:', responseText.substring(0, 500));
                
                // If we get HTML response, it's likely a server error page
                if (responseText.trim().startsWith('<!DOCTYPE')) {
                    console.error('Received HTML response instead of JSON');
                    throw new Error('Server returned an error. Please try again.');
                }
                
                throw new Error('Invalid response from server. ' + e.message);
            }
    
            // Handle specific HTTP status codes
            if (response.status === 403) {
                console.log('Received 403 Forbidden - CSRF token likely expired');
                showToast('Your session has expired. Refreshing page...', 'error');
                setTimeout(() => window.location.reload(), 1000);
                return;
            }
            
            if (response.status === 401) {
                console.log('Received 401 Unauthorized - Authentication required');
                showToast('Your session has expired. Please log in again.', 'error');
                setTimeout(() => window.location.href = base_url + 'login', 1500);
                return;
            }
    
            if (!response.ok) {
                throw new Error(result?.message || `Request failed with status ${response.status}`);
            }
    
            console.log('Sale cancelled successfully');
            clearCart();
            // Show success message with a checkmark icon
            showToast('✅ ' + (result.message || 'Sale cancelled successfully'), 'success');
            
            // Auto-close the cancel confirmation modal if it's open
            const cancelModal = document.getElementById('cancelModal');
            if (cancelModal) {
                cancelModal.style.display = 'none';
            }
            
            // Initialize event listeners
    const printBillBtn = document.getElementById('print-bill-btn');
    if (printBillBtn) {
        printBillBtn.addEventListener('click', printBill);
    }
            return result;
            
        } catch (error) {
            console.error('Error in cancelSale:', {
                name: error.name,
                message: error.message,
                stack: error.stack
            });
            
            // Check for CSRF token issues
            if (error.message.toLowerCase().includes('csrf') || 
                error.message.toLowerCase().includes('token') ||
                error.message.toLowerCase().includes('session')) {
                showToast('Your session has expired. Refreshing page...', 'error');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                showToast(error.message || 'Failed to cancel sale', 'error');
            }
            
            throw error;
        }
    }

    // Format date for display
    function formatDate(dateString) {
        try {
            const date = new Date(dateString);
            return date.toLocaleString('en-US', {
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });
        } catch (e) {
            console.error('Error formatting date:', e);
            return 'Just now';
        }
    }

    // Suspend button click handler
    if (suspendSaleBtn) {
        suspendSaleBtn.addEventListener('click', function(e) {
            e.stopPropagation(); // Prevent any parent click handlers
            suspendCurrentSale();
        }, { once: true });
    }

    // Function to suspend current sale
    async function suspendCurrentSale() {
        // Check if cart is empty
        if (cart.length === 0) {
            showToast('Cannot suspend an empty sale');
            return;
        }

        try {
            // Show loading state
            const originalText = suspendSaleBtn.textContent;
            suspendSaleBtn.disabled = true;
            suspendSaleBtn.textContent = 'Suspending...';
            
            // Create form data
            const formData = new FormData();
            
            // Add sale_id to form data - use window.currentSaleId if it exists
            if (window.currentSaleId) {
                formData.append('sale_id', window.currentSaleId);
            }
            
            // Add CSRF token directly to form data
            formData.append('<?php echo $this->security->get_csrf_token_name(); ?>', '<?php echo $this->security->get_csrf_hash(); ?>');
            
            // Also add it as a header for good measure
            const headers = new Headers();
            headers.append('X-CSRF-TOKEN', '<?php echo $this->security->get_csrf_hash(); ?>');
            headers.append('X-Requested-With', 'XMLHttpRequest');
            
            // Add sale data
            formData.append('sale_type', 'sale');
            formData.append('employee_id', '1'); // TODO: Get from session
            
            // Add items
            cart.forEach((item, index) => {
                if (item && item.id) {
                    formData.append(`items[${index}][item_id]`, item.id);
                    formData.append(`items[${index}][quantity]`, item.quantity || 1);
                    formData.append(`items[${index}][price]`, item.price || 0);
                    formData.append(`items[${index}][discount]`, item.discount || 0);
                    formData.append(`items[${index}][discount_type]`, item.discount_type || 0);
                }
            });
            
            // Add total discount information
            formData.append('discount_amount', discount.amount || 0);
            formData.append('discount_type', discount.type === 'fixed' ? 0 : 1);
            
            // Make the request with form data
            const response = await fetch(`${base_url}index.php/pwa_sales/suspend_pwa`, {
                method: 'POST',
                body: formData,
                headers: headers,
                credentials: 'same-origin'
            });
            
            // Get response as text first to handle potential HTML errors
            const responseText = await response.text();
            let data;
            
            try {
                data = JSON.parse(responseText);
                
                // Check for CSRF token refresh
                if (data.new_csrf_token) {
                    // Update the CSRF token in the form and retry
                    updateCsrfToken(data.new_csrf_token);
                    throw new Error('CSRF token refreshed. Please try again.');
                }
            } catch (e) {
                console.error('Error parsing response:', e);
                console.error('Response text:', responseText);
                throw new Error('Invalid server response. Please check console for details.');
            }
            
            if (!response.ok) {
                console.error('Server error:', data);
                throw new Error(data.error || 'Failed to suspend sale');
            }
            
            // Success
            showToast('Sale suspended successfully');
            clearCart();
            
            // Update suspended sales count
            const suspendedCount = document.getElementById('suspended-count');
            if (suspendedCount) {
                const count = parseInt(suspendedCount.textContent) || 0;
                suspendedCount.textContent = count + 1;
            }
            window.location.reload();
            
        } catch (error) {
            console.error('Error in suspendSale:', error);
            showToast(error.message || 'Failed to suspend sale. Please try again.');
        } finally {
            // Reset button state
            if (suspendSaleBtn) {
                suspendSaleBtn.disabled = false;
                suspendSaleBtn.textContent = 'Suspend';
            }
        }
    }

    // Function to update the suspended sales count in the UI
    async function updateSuspendedCount() {
        try {
            const response = await fetch('<?php echo site_url("pwa_sales/get_suspended_count"); ?>', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            
            if (data.success) {
                const suspendedCount = document.getElementById('suspended-count');
                if (suspendedCount) {
                    suspendedCount.textContent = data.count || '0';
                }
                return data.count || 0;
            } else {
                throw new Error(data.message || 'Failed to get suspended count');
            }
        } catch (error) {
            console.error('Error updating suspended count:', error);
            showToast('Error updating suspended sales count');
            return 0;
        }
    }

    // Function to update CSRF token in the page
    function updateCsrfToken(newToken) {
        // Update the token in forms
        document.querySelectorAll(`input[name="${csrf_token_name}"]`).forEach(input => {
            input.value = newToken;
        });
        // Update the global variable if it exists
        if (typeof csrf_token !== 'undefined') {
            csrf_token = newToken;
        }
    }

// Helper function to handle successful suspension
async function handleSuccessfulSuspension() {
    clearCart();
    await Promise.all([
        loadSuspendedSales(),
        updateSuspendedCount()
    ]);
    modal.style.display = 'none';
    showToast('Sale suspended successfully');
}

// Load suspended sales count
async function updateSuspendedCount() {
    try {
        const response = await fetch(`${base_url}index.php/pwa_sales/get_suspended_count`);
        const data = await response.json();
        
        if (data.success) {
            const countElement = document.getElementById('suspended-count');
            if (countElement) {
                countElement.textContent = data.count;
                // Show/hide the suspended sales button based on count
                const suspendedBtn = document.getElementById('suspended-sales-btn');
                if (suspendedBtn) {
                    suspendedBtn.style.display = data.count > 0 ? 'flex' : 'none';
                }
            }
        }
    } catch (error) {
        console.error('Error updating suspended count:', error);
    }
}

// Format date to a more readable format
function formatDate(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleString();
}

// Format currency with thousand separators
function formatCurrency(amount) {
    const number = parseFloat(amount || 0);
    return `${CURRENCY} ${number.toLocaleString(undefined, {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    })}`;
}

// Render suspended sales in the modal
function renderSuspendedSales(sales) {
    const container = document.getElementById('suspendedSalesList');
    if (!container) return;
    
    if (!sales || sales.length === 0) {
        container.innerHTML = `
            <div class="no-sales">
                <i class="fas fa-receipt"></i>
                <p>No suspended sales found</p>
            </div>`;
        return;
    }
    
    container.innerHTML = sales.map(sale => `
        <div class="suspended-sale-card">
            <div class="sale-header">
                <span class="sale-id">Sale #${sale.sale_id}</span>
                <span class="sale-date">${formatDate(sale.sale_time)}</span>
            </div>
            <div class="sale-details">
                <div class="sale-detail-row">
                    <span class="sale-detail-label">Customer:</span>
                    <span class="sale-detail-value">${sale.customer_name || 'Walk-in Customer'}</span>
                </div>
                ${dinnerTablesEnabled ? `
                <div class="sale-detail-row">
                    <span class="sale-detail-label">Table:</span>
                    <span class="sale-detail-value">${sale.dinner_table || 'N/A'}</span>
                </div>` : ''}
                <div class="sale-detail-row">
                    <span class="sale-detail-label">Items:</span>
                    <span class="sale-detail-value">${sale.total_quantity || 0}</span>
                </div>
                ${sale.comment ? `
                <div class="sale-detail-row">
                    <span class="sale-detail-label">Note:</span>
                    <span class="sale-detail-value" style="font-style: italic;">${sale.comment}</span>
                </div>` : ''}
            </div>
            <div class="sale-footer">
                <div class="sale-total">
                    Total: ${formatCurrency(sale.total || 0)}
                </div>
                <div class="sale-actions">
                    <button onclick="restoreSuspendedSale('${sale.sale_id}')" class="action-btn restore-btn">
                        <i class="fas fa-undo"></i> Restore
                    </button>
                </div>
            </div>
        </div>`
    ).join('');
}



    // Print bill function
    function printBill() {
        if (!cart || cart.length === 0) {
            showToast('Cart is empty - nothing to print');
            return;
        }
        
        // Calculate totals
        //const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const tax = calculateTaxAmount(subtotal);
        const displaySubtotal = calculateDisplaySubtotal(subtotal);
        discountAmount = calculateDiscount(displaySubtotal);
        const total = TAX_INCLUDED ? subtotal - discountAmount : displaySubtotal + tax - discountAmount;
        
        // Create print window
        const printWindow = window.open('', '_blank');
        if (!printWindow) {
            showToast('Please allow popups to print receipts');
            return;
        }
        
        // Generate receipt HTML
        const receiptHTML = `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Receipt</title>
                <style>
                    body { font-family: Arial, sans-serif; width: 80mm; margin: 0 auto; padding: 10px; }
                    .header { text-align: center; margin-bottom: 10px; }
                    .logo { max-width: 100%; height: auto; }
                    table { width: 100%; border-collapse: collapse; margin: 10px 0; }
                    th, td { padding: 5px; text-align: left; }
                    .right { text-align: right; }
                    .divider { border-top: 1px dashed #000; margin: 10px 0; }
                </style>
            </head>
            <body>
                <div class="header">
                    <img src="<?php echo base_url($this->Appconfig->get('company_logo') ? 'uploads/'.$this->Appconfig->get('company_logo') : 'images/logo.png'); ?>" class="logo">
                    <h2><?php echo $this->config->item('company'); ?></h2>
                    <p><?php echo nl2br($this->Appconfig->get('address')); ?></p>
                    <h3><?php echo $this->lang->line('common_bill'); ?></h3>
                </div>
                
                <div class="divider"></div>
                
                <table>
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="right">Qty</th>
                            <th class="right">Price</th>
                            <th class="right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${cart.map(item => `
                            <tr>
                                <td>${item.name}</td>
                                <td class="right">${item.quantity}</td>
                                <td class="right">${formatCurrency(item.price)}</td>
                                <td class="right">${formatCurrency(item.price * item.quantity)}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
                
                <div class="divider"></div>
                
                <table>
                    <tr>
                        <td>Subtotal:</td>
                        <td class="right">${formatCurrency(displaySubtotal)}</td>
                    </tr>
                    <tr>
                        <td>Tax:</td>
                        <td class="right">${formatCurrency(tax)}</td>
                    </tr>
                    <tr>
                        <td><strong>Total:</strong></td>
                        <td class="right"><strong>${formatCurrency(total)}</strong></td>
                    </tr>
                </table>
                
                <div class="divider"></div>
                
                <p style="text-align: center;">Thank you for your purchase!</p>
                <p style="text-align: center; font-size: 0.8em;"><?php echo nl2br($this->Appconfig->get('return_policy')); ?></p>
                
                <div style="text-align: center; margin-top: 15px;">
                    <img src="<?php echo base_url('images/vendbox_logo.png'); ?>" style="max-width: 100px; height: auto;">
                    <p style="font-size: 0.7em; font-weight: bold; margin-top: 5px;">Powered by: Truebits Technologies Ltd</p>
                </div>
            </body>
            </html>
        `;
        
        // Write and print
        printWindow.document.open();
        printWindow.document.write(receiptHTML);
        printWindow.document.close();
        
        setTimeout(() => {
            printWindow.print();
            printWindow.close();
        }, 500);
    }
    
    // Add event listener for print button
    document.getElementById('print-bill-btn')?.addEventListener('click', printBill);

    // Check for stored toast message on page load
    document.addEventListener('DOMContentLoaded', function() {
        const storedToast = sessionStorage.getItem('showToastAfterReload');
        if (storedToast) {
            showToast(storedToast, 3000); // Show for 5 seconds
            sessionStorage.removeItem('showToastAfterReload'); // Clear the stored message
        }
    });

    // Show toast notification
    function showToast(message, duration = 3500) {
        // Create toast element if it doesn't exist
        let toast = document.querySelector('.toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'toast';
            document.body.appendChild(toast);
            
            // Add styles if not already added
            if (!document.getElementById('toast-styles')) {
                const style = document.createElement('style');
                style.id = 'toast-styles';
                style.textContent = `
                    .toast {
                        position: fixed;
                        bottom: 20px;
                        left: 50%;
                        transform: translateX(-50%) translateY(100px);
                        background-color: #333;
                        color: white;
                        padding: 12px 24px;
                        border-radius: 4px;
                        z-index: 1000;
                        opacity: 0;
                        transition: opacity 0.3s, transform 0.3s;
                        max-width: 80%;
                        text-align: center;
                    }
                    .toast.show {
                        opacity: 1;
                        transform: translateX(-50%) translateY(0);
                    }
                `;
                document.head.appendChild(style);
            }
        }
        
        // Set message and show
        toast.textContent = message;
        toast.classList.add('show');
        
        // Hide after duration
        setTimeout(() => {
            toast.classList.remove('show');
            // Remove from DOM after animation
            setTimeout(() => {
                if (toast && document.body.contains(toast)) {
                    document.body.removeChild(toast);
                }
            }, 300);
        }, duration);
    }

    // Initialize the application
    async function init() {
        console.log('Initializing application...');
        
        // Initialize suspended sales
    await loadSuspendedSales();
    
    // Initialize suspended sales button click handler
    if (suspendedSalesBtn) {
        suspendedSalesBtn.addEventListener('click', function() {
            loadSuspendedSales();
            modal.style.display = 'block';
        });
    }
    
    // Close modal when clicking the close button
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    }
    
    // Initialize suspended sales count
    await updateSuspendedCount();
        
        try {
            // Initialize search first
            initSearch();
            
            // Load any saved cart from localStorage
            const savedCart = localStorage.getItem('posCart');
            if (savedCart) {
                try {
                    cart = JSON.parse(savedCart);
                    console.log('Loaded cart from localStorage:', cart);
                    updateCart();
                } catch (e) {
                    console.error('Error parsing saved cart:', e);
                    cart = [];
                    localStorage.removeItem('posCart');
                }
            }
         
            // Close modal button
            if (closeBtn) {
                closeBtn.addEventListener('click', function() {
                    if (modal) modal.style.display = 'none';
                });
            }
            
            // Load suspended sales
            //loadSuspendedSales();
            
            // Setup checkout button to show payment modal
            if (checkoutBtn) {
                checkoutBtn.addEventListener('click', function() {
                    if (cart.length === 0) {
                        alert('Cart is empty');
                        return;
                    }
                    
                    // Calculate total amount due
                    //const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                    const tax = calculateTaxAmount(subtotal);
                    const displaySubtotal = calculateDisplaySubtotal(subtotal);
                    discountAmount = calculateDiscount(displaySubtotal);
                    const total = TAX_INCLUDED ? subtotal - discountAmount : displaySubtotal + tax - discountAmount;
                    
                    // Update modal with amount due
                    document.getElementById('amount-due').textContent = formatCurrency(total);
                    document.getElementById('tendered-amount').value = total.toFixed(2);
                    
                    // Show modal
                    document.getElementById('payment-modal').style.display = 'flex';
                });
            }
            
            console.log('Application initialized successfully');
        } catch (error) {
            console.error('Error initializing application:', error);
        }
    }
    
    // Start the application
    init();

    // Hide results when clicking outside
    if (searchResults) {
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.search-input')) {
                searchResults.style.display = 'none';
            }
        });
    }

    // Payment Modal Functionality
    const paymentModal = document.getElementById('payment-modal');
    const amountDueSpan = document.getElementById('amount-due');
    const tenderedAmount = document.getElementById('tendered-amount');
    const closeModal = document.querySelector('.close-modal');
    const cancelPayment = document.getElementById('cancel-payment');
    const processPayment = document.getElementById('process-payment');

    // Show payment modal when checkout is clicked
    // Suspend sale button click handler
    if (suspendSaleBtn) {
        suspendSaleBtn.addEventListener('click', function() {
            if (cart.length === 0) {
                suspendSaleBtn.disabled = true;
                showToast('Cart is already empty');
                return;
            }
            
            // Show success message
            showToast('Sale suspended successfully');
            
            // Clear the cart after a short delay to show the toast
            setTimeout(() => {
                clearCart();
            }, 500);
        });
    }

    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', function() {
            if (cart.length === 0) {
                alert('Cart is empty');
                return;
            }
            
            // Calculate totals
            //const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            discountAmount = calculateDiscount(subtotal);
            const subtotalAfterDiscount = subtotal - discountAmount;
            const tax = calculateTaxAmount(subtotalAfterDiscount);
            const total = subtotalAfterDiscount + tax;
            
            // Update modal with amount due
            const balanceDueElement = document.getElementById('balance-due');
            const dueAmountElement = document.getElementById('due-amount');
            const changeDueElement = document.getElementById('change-due');
            const cartChangeRow = document.querySelector('.cart-summary .change-due');
            
            if (amountDueSpan) amountDueSpan.textContent = formatCurrency(total);
            if (balanceDueElement) balanceDueElement.textContent = formatCurrency(total);
            if (tenderedAmount) tenderedAmount.value = total.toFixed(2);
            
            // Reset due amount display when modal opens
            if (dueAmountElement) dueAmountElement.textContent = formatCurrency(total);
            if (changeDueElement) changeDueElement.textContent = '0.00';
            if (cartChangeRow) cartChangeRow.style.display = 'none';
            
            // Show modal
            if (paymentModal) paymentModal.style.display = 'flex';
        });
    }

    // Close modal functions
    function closePaymentModal() {
        paymentModal.style.display = 'none';
    }

    if (closeModal) closeModal.addEventListener('click', closePaymentModal);
    if (cancelPayment) cancelPayment.addEventListener('click', closePaymentModal);

    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target === paymentModal) {
            closePaymentModal();
        }
    });

    // Process payment
    if (processPayment) {
        // Function to update due amount display
        function updateDueDisplay() {
            const amountTendered = parseFloat(tenderedAmount?.value || 0);
            const amountDue = parseFloat(amountDueSpan?.textContent?.replace(/[^0-9.-]+/g,"") || 0);
            const difference = amountTendered - amountDue;
            
            const dueLabel = document.getElementById('due-label');
            const dueAmount = document.getElementById('due-amount');
            const cartChangeDue = document.getElementById('change-due');
            const cartChangeRow = document.querySelector('.cart-summary .change-due');
            
            if (difference > 0) {
                // Show Change Due
                if (dueLabel) dueLabel.textContent = 'Change Due:';
                if (dueAmount) {
                    dueAmount.textContent = formatCurrency(difference);
                    dueAmount.style.color = '#28a745';
                }
                
                // Update cart summary
                if (cartChangeDue) cartChangeDue.textContent = formatCurrency(difference);
                if (cartChangeRow) cartChangeRow.style.display = 'flex';
            } else {
                // Show Balance Due
                if (dueLabel) dueLabel.textContent = 'Balance Due:';
                if (dueAmount) {
                    dueAmount.textContent = formatCurrency(Math.max(0, amountDue - amountTendered));
                    dueAmount.style.color = '';
                }
                
                // Hide change in cart summary
                if (cartChangeRow) cartChangeRow.style.display = 'none';
            }
        }
        
        // Add event listener for tendered amount changes
        const tenderedAmountInput = document.getElementById('tendered-amount');
        if (tenderedAmountInput) {
            tenderedAmountInput.addEventListener('input', updateDueDisplay);
        }
        processPayment.addEventListener('click', function() {
            const paymentType = document.getElementById('payment-type').value;
            const amountTendered = parseFloat(tenderedAmount.value) || 0;
            const amountDue = parseFloat(amountDueSpan.textContent.replace(/[^0-9.-]+/g,""));
            
            if (amountTendered < amountDue) {
                alert('Tendered amount cannot be less than amount due');
                return;
            }
            
            // Process the payment
            const formData = new FormData();
            formData.append('items', JSON.stringify(cart));
            formData.append('payment_type', paymentType);
            formData.append('amount_tendered', amountTendered);
            formData.append('<?php echo $this->security->get_csrf_token_name(); ?>', '<?php echo $this->security->get_csrf_hash(); ?>');
            
            fetch("<?php echo site_url('sales/complete_sale'); ?>", {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '<?php echo $this->security->get_csrf_hash(); ?>',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => {
                if (!response.ok) {
                    return response.text().then(text => {
                        try {
                            // Try to parse as JSON first
                            const data = JSON.parse(text);
                            throw new Error(data.message || 'Server error');
                        } catch (e) {
                            // If not JSON, use the text as error message
                            throw new Error(text || 'Server returned an error');
                        }
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    alert('Payment processed successfully!');
                    cart = [];
                    updateCart();
                    closePaymentModal();
                    
                    // Optionally print receipt
                    if (window.printBill) {
                        window.printBill();
                    }
                } else {
                    throw new Error(data.message || 'Error processing payment');
                }
            })
            .catch(error => {
                console.error('Payment error:', error);
                alert('Error: ' + (error.message || 'Unable to process payment. Please try again.'));
            });
        });
    }
</script>