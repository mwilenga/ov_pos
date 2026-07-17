<?php $this->load->view("pwa/partial/header"); ?>
<link rel="stylesheet" type="text/css" href="css/pwa/items.css"/>


<div class="pwa-container">
    <div class="items-header">
        <div class="search-filter">
            <div class="top-bar">
                <input type="text" placeholder="Search items..." class="search-input" id="search-items" autofocus>
                <?php 
                        if (count($stock_locations) > 1)
                        {
                            echo form_dropdown('stock_location', $stock_locations, $stock_location, array('id'=>'stock_location', 'class'=>'stock-location-select selectpicker show-menu-arrow', 'data-style'=>'btn-default btn-sm', 'data-width'=>'fit'));
                        }
                    ?>
            </div>
            <div class="categories-container">
                <div class="categories-scroll">
                    <?php foreach ($categories as $category_id => $category_name): ?>
                        <span class="category-badge <?= ($category_id === '') ? 'active' : '' ?>" 
                            data-category="<?= htmlspecialchars($category_id) ?>">
                            <?= htmlspecialchars($category_name) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="filter-row">
                <div class="stock-filters">
                    <span class="stock-filter in-stock">In Stock</span>
                    <span class="stock-filter out-stock">Stock Out</span>
                </div>
                
            </div>
        </div>
    </div>
    
    <div class="items-list" id="items-container">
            <?php foreach($items as $item): ?>
            <div class="item-card" data-item-id="<?= $item->item_id ?>" data-category="<?= $item->category ?>">
                <div class="item-image">
                    <?php if(!empty($item->pic_filename)): ?>
                        <img src="<?= base_url('uploads/item_pics/' . $item->pic_filename) ?>" alt="<?= $item->name ?>" class="item-img">
                    <?php else: ?>
                        <div class="item-initial"><?= substr($item->name, 0, 1) ?></div>
                    <?php endif; ?>
                </div>
                <div class="item-details">
                    <h4 class="item-name"><?= htmlspecialchars($item->name) ?></h4>
                    <?php if(!empty($item->attributes)): ?>
                        <div class="item-attributes">
                            <?php foreach($item->attributes as $attr): ?>
                                <span class="attribute-badge"><?= htmlspecialchars($attr->attribute_value) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <div class="item-meta">
                        <span class="item-category"><?= $item->category ?></span>
                        <span class="item-price"><?= to_currency($item->unit_price) ?></span>
                        <span class="item-stock <?= $item->quantity > 0 ? 'in-stock' : 'out-stock' ?>">
                            <?= number_format($item->quantity, 2) ?>
                        </span>
                    </div>
                </div>
                <button class="item-action-btn" data-item-id="<?= $item->item_id ?>">
                    <i class="icon-chevron-right"></i>
                </button>
            </div>
            <?php endforeach; ?>
        </div>
        <!-- Item Detail Modal -->
<div id="item-modal" class="modal">
    <div class="modal-content">
        <!-- Modal Close Button (top right) -->
        <span class="close">&times;</span>
        
        <div class="modal-body">
            <!-- Header Section with Image and Text -->
            <header class="modal-header-container">
                <!-- Item Image -->
                <div class="modal-image-container">
                    <figure class="modal-image">
                        <img id="modal-item-image" src="" alt="" class="item-img">
                        <figcaption id="modal-item-initial" class="item-initial" aria-hidden="true"></figcaption>
                    </figure>
                </div>
                
                <!-- Text Content -->
                <div class="modal-text-content">
                    <h2 id="modal-item-name" class="modal-title"></h2>
                    
                    <!-- Category and Attributes -->
                    <div class="modal-meta">
                        <span id="modal-item-category" class="category-badge"></span>
                        <span id="modal-item-attributes" class="attributes-container"></span>
                    </div>
                </div>
            </header>
            
            <!-- Divider -->
            <hr class="modal-divider">
            
            <!-- Item Details -->
            <section class="modal-details">
                <dl class="detail-list">
                    <div class="detail-row">
                        <dt class="detail-label">Item ID:</dt>
                        <dd id="modal-item-id" class="detail-value"></dd>
                    </div>
                    <div class="detail-row">
                        <dt class="detail-label">Price:</dt>
                        <dd id="modal-item-price" class="detail-value"></dd>
                    </div>
                    <div class="detail-row">
                        <dt class="detail-label">Cost Price:</dt>
                        <dd id="modal-item-cost-price" class="detail-value"></dd>
                    </div>
                    <div class="detail-row">
                        <dt class="detail-label">Current Stock:</dt>
                        <dd id="modal-item-stock" class="detail-value"></dd>
                    </div>
                    <div class="detail-row">
                        <dt class="detail-label">Reorder Level:</dt>
                        <dd id="modal-item-reorder-level" class="detail-value"></dd>
                    </div>
                    <div class="detail-row" id="modal-item-supplier-container">
                        <dt class="detail-label">Supplier:</dt>
                        <dd id="modal-item-supplier" class="detail-value"></dd>
                    </div>
                    <div class="detail-row" id="modal-item-description-container">
                        <dt class="detail-label">Description:</dt>
                        <dd id="modal-item-description" class="detail-value"></dd>
                    </div>
                </dl>
            </section>
            
            <!-- Action Buttons -->
            <!--footer class="modal-actions">
                <button id="view-movement-btn" class="movement-btn" aria-label="View item movement history">
                    <i class="icon-movement" aria-hidden="true"></i> View Item Movement
                </button>
            </footer-->
        </div>
    </div>
</div>                        
</div>
<?php $this->load->view("pwa/partial/footer"); ?>

<script>
    // Base URL for AJAX requests
    const base_url = '<?= base_url() ?>';

    // Initialize stock location select element
    const stockLocationSelect = document.getElementById('stock_location');
    let currentStockLocation = stockLocationSelect.value;

    // Search functionality
    document.getElementById('search-items').addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const items = document.querySelectorAll('.item-card');
        
        items.forEach(item => {
            const itemName = item.querySelector('.item-name').textContent.toLowerCase();
            if(itemName.includes(searchTerm)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Category Badge Filtering
    document.querySelectorAll('.category-badge').forEach(badge => {
        badge.addEventListener('click', function() {
            // Remove active class from all badges
            document.querySelectorAll('.category-badge').forEach(b => b.classList.remove('active'));
            // Add active to clicked badge
            this.classList.add('active');
            
            const selectedCategory = this.dataset.category;
            const items = document.querySelectorAll('.item-card');
            
            items.forEach(item => {
                if (selectedCategory === '') {
                    // Show all items when "All" is selected
                    item.style.display = 'flex';
                } else {
                    // Show only items matching the selected category
                    item.style.display = (item.dataset.category === selectedCategory) 
                        ? 'flex' 
                        : 'none';
                }
            });
        });
    });

    // Stock filter
    document.querySelectorAll('.stock-filter').forEach(filter => {
        filter.addEventListener('click', function() {
            const filterType = this.classList.contains('in-stock') ? 'in-stock' : 'out-stock';
            const items = document.querySelectorAll('.item-card');
            
            items.forEach(item => {
                const stockElement = item.querySelector('.item-stock');
                if(stockElement.classList.contains(filterType)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
                this.classList.add('active');
                
                // Remove active class from other filter
                const otherFilter = document.querySelector(`.stock-filter:not(.${filterType})`);
                if (otherFilter) {
                    otherFilter.classList.remove('active');
                }
            });
        });
    });

    // Function to update item quantities based on stock location
    async function updateItemQuantities() {
        const newStockLocation = stockLocationSelect.value;
        
        if (newStockLocation === currentStockLocation) return;
        
        // Update all item quantities
        const itemCards = document.querySelectorAll('.item-card');
        
        // Create a map of item IDs to their elements
        const itemElements = new Map();
        itemCards.forEach(item => {
            const itemId = item.dataset.itemId;
            const stockElement = item.querySelector('.item-stock');
            itemElements.set(itemId, { item, stockElement });
        });

        // Get unique item IDs
        const itemIds = Array.from(itemElements.keys());
        
        // Fetch quantities for all items in this location
        try {
            // Encode the parameters to avoid URI disallowed characters error
            const encodedItemIds = encodeURIComponent(itemIds.join(','));
            const encodedLocation = encodeURIComponent(newStockLocation);
            const response = await fetch(`${base_url}items/get_item_quantity_by_location/${encodedItemIds}/${encodedLocation}`);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            const data = await response.json();
            console.log('Response data:', data);
            
            // Update quantities for each item
            data.quantities.forEach(quantity => {
                // Find all stock elements for this item
                const itemCard = document.querySelector(`[data-item-id="${quantity.item_id}"]`);
                if (itemCard) {
                    // Update the stock element in the card
                    const stockElement = itemCard.querySelector('.item-stock');
                    if (stockElement) {
                        // Format number similar to PHP's number_format
                        const formattedQuantity = Number(quantity.quantity).toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                        stockElement.textContent = formattedQuantity;
                        
                        // Update the stock status class
                        if (quantity.quantity > 0) {
                            stockElement.classList.remove('out-stock');
                            stockElement.classList.add('in-stock');
                        } else {
                            stockElement.classList.remove('in-stock');
                            stockElement.classList.add('out-stock');
                        }
                    }
                }
            });
        } catch (error) {
            console.error('Error fetching quantities:', error);
        }
        
        currentStockLocation = newStockLocation;
    }

    // Stock location change handler
    stockLocationSelect.addEventListener('change', async function() {
        try {
            await updateItemQuantities();
            // Re-apply stock filters after quantities have been updated
            const activeFilter = document.querySelector('.stock-filter.active');
            if (activeFilter) {
                // Instead of triggering a click, we'll manually apply the filter
                const filterType = activeFilter.classList.contains('in-stock') ? 'in-stock' : 'out-stock';
                const items = document.querySelectorAll('.item-card');
                
                items.forEach(item => {
                    const stockElement = item.querySelector('.item-stock');
                    if(stockElement.classList.contains(filterType)) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            }
        } catch (error) {
            console.error('Error updating quantities:', error);
        }
    });

    // Modal functionality
    const modal = document.getElementById('item-modal');
    const closeBtn = document.querySelector('.close');
    //const movementBtn = document.getElementById('view-movement-btn');

    // Function to open modal with item data
    function openItemModal(itemId) {
        // Find the item card in the DOM
        const itemCard = document.querySelector(`.item-card[data-item-id="${itemId}"]`);
        
        if (!itemCard) return;
        
        // Get data from the card
        const itemData = {
            name: itemCard.querySelector('.item-name').textContent,
            category: itemCard.querySelector('.item-category').textContent,
            price: itemCard.querySelector('.item-price').textContent,
            stock: itemCard.querySelector('.item-stock').textContent,
            stockStatus: itemCard.querySelector('.item-stock').classList.contains('in-stock') ? 'In Stock' : 'Out of Stock',
            itemId: itemCard.dataset.itemId
        };
        
        // Set basic info
        document.getElementById('modal-item-name').textContent = itemData.name;
        document.getElementById('modal-item-category').textContent = itemData.category;
        document.getElementById('modal-item-price').textContent = itemData.price;
        document.getElementById('modal-item-stock').textContent = `${itemData.stock} (${itemData.stockStatus})`;
        document.getElementById('modal-item-id').textContent = itemData.itemId;
        
        // Handle image
        const imgElement = itemCard.querySelector('.item-img');
        const initialElement = itemCard.querySelector('.item-initial');
        const modalImg = document.getElementById('modal-item-image');
        const modalInitial = document.getElementById('modal-item-initial');
        
        if (imgElement && imgElement.src) {
            modalImg.src = imgElement.src;
            modalImg.style.display = 'block';
            modalInitial.style.display = 'none';
        } else if (initialElement) {
            modalInitial.textContent = initialElement.textContent;
            modalInitial.style.display = 'flex';
            modalImg.style.display = 'none';
        }
        
        // Handle attributes
        const attributesContainer = document.getElementById('modal-item-attributes');
        attributesContainer.innerHTML = '';
        
        const attributesElement = itemCard.querySelector('.item-attributes');
        if (attributesElement) {
            const attributeBadges = attributesElement.querySelectorAll('.attribute-badge');
            attributeBadges.forEach(badge => {
                const tag = document.createElement('span');
                tag.className = 'attribute-tag';
                tag.textContent = badge.textContent;
                attributesContainer.appendChild(tag);
            });
        }
        
        // Set movement button click handler
        /*
        movementBtn.onclick = function() {
            window.location.href = `<?= site_url('items/movement/') ?>${itemData.itemId}`;
        };*/
        
        // Show modal
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }

// Close modal
function closeModal() {
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Event listeners
closeBtn.addEventListener('click', closeModal);

window.addEventListener('click', (event) => {
    if (event.target === modal) {
        closeModal();
    }
});

// Update item click handler
document.querySelectorAll('.item-action-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const itemId = this.dataset.itemId;
        openItemModal(itemId);
    });
});
</script>