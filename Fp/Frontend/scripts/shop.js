// === FINAL shop.js ===
let filteredProducts = [];
console.log('shop.js loaded');
document.addEventListener('DOMContentLoaded', () => {
    // This event comes from main.js after products are fetched from the database
    document.addEventListener('store:productsLoaded', () => {
        filteredProducts = window.store.products;
        renderShopProducts();
    });
    // This handles the case where products are already loaded
    if (window.store && window.store.products.length > 0) {
        filteredProducts = window.store.products;
        renderShopProducts();
    }
    // filter inputs
    document.querySelectorAll('input[name="category"], input[name="rating"], input[name="special"]').forEach(input => {
        input.addEventListener('change', filterProducts);
    });
    const priceRange = document.getElementById('priceRange');
    if (priceRange) {
        priceRange.addEventListener('input', (e) => {
            document.getElementById('maxPrice').textContent = '$' + e.target.value;
            filterProducts();
        });
    }
    document.getElementById('clearFilters')?.addEventListener('click', () => {
        document.querySelectorAll('input[type="checkbox"], input[type="radio"]').forEach(input => input.checked = false);
        if (priceRange) { priceRange.value = priceRange.max || 50; document.getElementById('maxPrice').textContent = '$' + priceRange.value; }
        filteredProducts = [...window.store.products];
        renderShopProducts();
    });
});


function filterProducts() {
    const categories = Array.from(document.querySelectorAll('input[name="category"]:checked')).map(cb => cb.value);
    const priceMax = parseFloat(document.getElementById('priceRange')?.value || "0");
    const ratingFilter = document.querySelector('input[name="rating"]:checked')?.value || 'all';
    const organicChecked = !!document.querySelector('input[name="special"][value="organic"]')?.checked;
    const saleChecked = !!document.querySelector('input[name="special"][value="sale"]')?.checked;

    filteredProducts = window.store.products.filter(product => {
        if (categories.length > 0 && !categories.includes(product.category)) return false;
        if (!isNaN(priceMax) && priceMax > 0 && product.price > priceMax) return false;
        if (ratingFilter !== 'all' && product.rating < parseFloat(ratingFilter)) return false;
        if (organicChecked && !product.organic) return false;
        if (saleChecked && !(product.discount_price !== null && product.discount_price < product.price)) return false;
        return true;
    });
    renderShopProducts();
}

function renderShopProducts() {
    const container = document.getElementById('productsGrid');
    if (!container) {
        console.warn('productsGrid container not found');
        return;
    }
    const productsToShow = (typeof filteredProducts !== 'undefined' && filteredProducts.length > 0) ? filteredProducts : window.store.products;
    if (!productsToShow || productsToShow.length === 0) {
        container.innerHTML = '<p>No products found.</p>';
        return;
    }
    container.innerHTML = productsToShow.map(product => {
        const hasDiscount = product.discount_price !== null && product.discount_price < product.price;
        return `
        <div class="product-card">
            <div class="product-image">
                <img src="images/${product.image}" alt="${product.name}">
            </div>
            <div class="product-info">
                <div class="product-category">${product.category || ''}</div>
                <h3 class="product-name">${product.name}</h3>
                <p class="product-desc">${product.description || ''}</p>
                <div class="product-rating">
                    <span class="stars">${'★'.repeat(Math.round(product.rating))}${'☆'.repeat(5 - Math.round(product.rating))}</span>
                    <span class="rating-text">${product.rating ? product.rating.toFixed(1) : ''}</span>
                </div>
                <div class="product-price">
                    <span class="current-price">${window.store.formatPrice(hasDiscount ? product.discount_price : product.price)}</span>
                    ${hasDiscount ? `<span class="original-price">${window.store.formatPrice(product.price)}</span>` : ''}
                </div>
                <button class="btn btn-primary add-to-cart-btn" data-product-id="${product.id}">Add to Cart</button>
            </div>
        </div>
        `;
    }).join('');
}


// Use a single event listener for all "Add to Cart" buttons
document.addEventListener('click', (e) => {
    if (e.target && e.target.classList.contains('add-to-cart-btn')) {
        const productId = e.target.dataset.productId;
        window.store.addToCart(productId);
        // Cart count will update via event below
    }
});

// Listen for cart updates and update cart count immediately
document.addEventListener('store:cartUpdated', function() {
    if (window.store && typeof window.store.updateCartCount === 'function') {
        window.store.updateCartCount();
    }
});