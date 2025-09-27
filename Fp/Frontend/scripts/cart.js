// This is the main function that will display the cart
function renderCartPage() {
    // First, make sure the global store from main.js exists and is ready
    if (!window.store || typeof window.store.cart === 'undefined') {
        return; 
    }

    // Always reload cart from localStorage in case it was updated elsewhere
    if (window.store && typeof window.store.loadCart === 'function') {
        window.store.cart = window.store.loadCart();
    }
    const cart = window.store.cart;
    const itemsContainer = document.getElementById('cartItemsContainer');
    const mainCartView = document.getElementById('cartView');
    const emptyCartView = document.getElementById('emptyCartMessage');

    // This check prevents the error
    if (!mainCartView || !emptyCartView || !itemsContainer) return;

    if (!cart || cart.length === 0) {
        mainCartView.style.display = 'none';
        emptyCartView.style.display = 'block';
        itemsContainer.innerHTML = '';
    } else {
        mainCartView.style.display = 'block';
        emptyCartView.style.display = 'none';
        // Render cart items
        itemsContainer.innerHTML = cart.map(item => `
            <div class="cart-item" style="display: flex; align-items: center; margin-bottom: 1.5rem; border-bottom: 1px solid #eee; padding-bottom: 1rem;">
                <img src="${item.image || 'images/placeholder.png'}" alt="${item.name}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; margin-right: 1rem;">
                <div style="flex: 1;">
                    <div style="font-weight: bold; font-size: 1.1rem;">${item.name}</div>
                    <div style="color: #888; font-size: 0.95rem;">${item.category || ''}</div>
                    <div style="margin-top: 0.5rem;">
                        <button onclick="window.store.updateCartItemQuantity(${item.id}, 'decrease')" style="padding: 0.2rem 0.7rem;">-</button>
                        <span style="margin: 0 0.7rem;">${item.quantity}</span>
                        <button onclick="window.store.updateCartItemQuantity(${item.id}, 'increase')" style="padding: 0.2rem 0.7rem;">+</button>
                    </div>
                </div>
                <div style="font-weight: bold; min-width: 70px; text-align: right;">₹${(item.price * item.quantity).toFixed(2)}</div>
                <button onclick="window.store.removeFromCart(${item.id})" style="margin-left: 1rem; color: #e74c3c; background: none; border: none; font-size: 1.2rem; cursor: pointer;" title="Remove"><i class="fas fa-trash"></i></button>
            </div>
        `).join('');
        // Update subtotal and total
        const subtotal = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
        const subtotalElem = document.getElementById('subtotal');
        const totalElem = document.getElementById('total');
    if (subtotalElem) subtotalElem.textContent = `₹${subtotal.toFixed(2)}`;
    if (totalElem) totalElem.textContent = `₹${subtotal.toFixed(2)}`;

        // Attach checkout button event listener after rendering
        const checkoutBtn = document.getElementById('checkoutBtn');
        if (checkoutBtn) {
            checkoutBtn.onclick = function() {
                window.location.href = 'checkout.html';
            };
        }
    }
}

// --- Main Execution Logic ---


// Listen for the signal from main.js that the store is 100% ready
document.addEventListener('store:storeInitialized', renderCartPage);

// Also, refresh the cart whenever it's updated
document.addEventListener('store:cartUpdated', renderCartPage);

// Run once when the DOM is ready as a fallback
document.addEventListener('DOMContentLoaded', renderCartPage);