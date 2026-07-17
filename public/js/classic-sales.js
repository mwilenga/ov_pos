document.addEventListener('DOMContentLoaded', function () {
    const categoryContainer = document.getElementById('category-container');
    const itemGrid = document.getElementById('item-grid');
    const paginationContainer = document.getElementById('pagination-container');

    let currentPage = 1;
    let currentCategory = '';

    const fetchItems = (page, category) => {
        const fetchUrl = new URL(itemGrid.dataset.fetchUrl);
        fetchUrl.searchParams.append('page', page);
        fetchUrl.searchParams.append('category', category);

        fetch(fetchUrl)
            .then(response => response.json())
            .then(data => {
                renderItems(data.items);
                renderPagination(data.total_pages, data.current_page);
            });
    };

    const renderItems = (items) => {
        itemGrid.innerHTML = ''; // Clear existing items
        const baseUrl = itemGrid.dataset.baseUrl;
        items.forEach(item => {
            const imageSrc = item.pic_filename && item.pic_filename !== '' 
                ? `${baseUrl}uploads/item_pics/${item.pic_filename}` 
                : `${baseUrl}images/placeholder.svg`;

            const itemCard = `
                <div class="item-card" data-item-id="${item.item_id}" data-category="${item.category}">
                    <div class="item-card-image">
                        <img src="${imageSrc}" alt="${item.name}">
                    </div>
                    <div class="item-card-details">
                        <div class="item-card-name">${item.name}</div>
                        <div class="item-card-attributes">
                            ${item.attributes.trim() ? item.attributes.trim().split(' ').map(attr => `<span class="attribute-badge">${attr}</span>`).join('') : ''}
                        </div>
                        <div class="item-card-price">${item.unit_price}</div>
                        <div class="item-card-stock ${item.stock_status.includes('Out of Stock') ? 'out-of-stock' : ''}">${item.stock_status}</div>
                    </div>
                    <div class="item-card-actions">
                        <div class="quantity-stepper">
                            <button class="quantity-btn minus">-</button>
                            <span class="quantity">1</span>
                            <button class="quantity-btn plus">+</button>
                        </div>
                        <button class="btn btn-primary add-to-cart-btn">Add</button>
                    </div>
                </div>
            `;
            itemGrid.insertAdjacentHTML('beforeend', itemCard);
        });
    };

    const renderPagination = (totalPages, currentPage) => {
        paginationContainer.innerHTML = '';
        if (totalPages <= 1) return;

        for (let i = 1; i <= totalPages; i++) {
            const dot = document.createElement('span');
            dot.classList.add('pagination-dot');
            if (i === currentPage) {
                dot.classList.add('active');
            }
            dot.dataset.page = i;
            dot.addEventListener('click', () => fetchItems(i, currentCategory));
            paginationContainer.appendChild(dot);
        }
    };

    // Event delegation for item actions
    itemGrid.addEventListener('click', function(e) {
        const itemCard = e.target.closest('.item-card');
        if (!itemCard) return;

        const quantityEl = itemCard.querySelector('.quantity');
        let quantity = parseInt(quantityEl.textContent);

        if (e.target.classList.contains('plus')) {
            quantityEl.textContent = ++quantity;
        } else if (e.target.classList.contains('minus')) {
            if (quantity > 1) {
                quantityEl.textContent = --quantity;
            }
        }

        // The 'add-to-cart-btn' is now a general purpose button
        // that adds the currently displayed quantity.
        if (e.target.classList.contains('add-to-cart-btn')) {
            // Get the current quantity from the counter
            const itemId = itemCard.dataset.itemId; // HTML uses data-item-id but JS converts to camelCase
            console.log('Adding item', itemId, 'with quantity', quantity);
            
            // Create a form to submit the item to the cart
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = itemGrid.dataset.addUrl; // URL from data-add-url attribute
            form.style.display = 'none';
            
            // Add CSRF token (required by CodeIgniter for security)
            if (itemGrid.dataset.csrfName && itemGrid.dataset.csrfHash) {
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = itemGrid.dataset.csrfName;
                csrfInput.value = itemGrid.dataset.csrfHash;
                form.appendChild(csrfInput);
            }
            
            // Create quantity parameter
            const quantityParam = document.createElement('input');
            quantityParam.type = 'hidden';
            quantityParam.name = 'quantity';
            // Ensure quantity is a number - this is crucial
            quantityParam.value = Number(quantity).toString();
            form.appendChild(quantityParam);
            
            // Add item ID input
            const itemInput = document.createElement('input');
            itemInput.type = 'hidden';
            itemInput.name = 'item';
            itemInput.value = itemId;
            form.appendChild(itemInput);
            
            // Submit the form
            document.body.appendChild(form);
            form.submit();
        }
    });

    // Category filter event listener
    categoryContainer.addEventListener('click', function(event) {
        if (event.target.matches('.category-tab')) {
            document.querySelectorAll('.category-tab').forEach(t => t.classList.remove('active'));
            event.target.classList.add('active');
            currentCategory = event.target.dataset.category;
            fetchItems(1, currentCategory);
        }
    });

    // Initial load
    const initialActiveTab = document.querySelector('.category-tab[data-category=""]');
    if(initialActiveTab) {
        initialActiveTab.classList.add('active');
    }
    fetchItems(currentPage, currentCategory);
});
