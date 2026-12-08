const searchToggle = document.querySelector('#searchToggle');
const searchPanel = document.querySelector('#searchPanel');
const productModal = document.querySelector('#productModal');
const cartDrawer = document.querySelector('#cartDrawer');
const drawerBackdrop = document.querySelector('#drawerBackdrop');
const cartCount = document.querySelector('#cartCount');
const cartItems = document.querySelector('#cartItems');
const cartSubtotal = document.querySelector('#cartSubtotal');

let quantity = 1;
let selectedProduct = null;
let cart = JSON.parse(localStorage.getItem('oplink-cart') || '[]');

function saveCart() {
    localStorage.setItem('oplink-cart', JSON.stringify(cart));
    renderCart();
}

function addToCart(product, amount = 1) {
    const existing = cart.find((item) => item.id === product.id);
    if (existing) {
        existing.quantity += amount;
    } else {
        cart.push({ ...product, quantity: amount });
    }
    saveCart();
    openCart();
}

function renderCart() {
    cartCount.textContent = cart.reduce((total, item) => total + item.quantity, 0);
    cartSubtotal.textContent = `$${cart.reduce((total, item) => total + (Number(item.price) * item.quantity), 0).toFixed(2)}`;

    if (!cart.length) {
        cartItems.innerHTML = '<p class="empty-state">Your cart is empty.</p>';
        return;
    }

    cartItems.innerHTML = cart.map((item) => `
        <div class="cart-item">
            <img src="${item.image}" alt="${item.name}">
            <div class="cart-item-info">
                <strong>${item.name}</strong>
                <span>Qty ${item.quantity} · $${(Number(item.price) * item.quantity).toFixed(2)}</span>
            </div>
            <button class="cart-item-remove" type="button" data-remove-id="${item.id}" aria-label="Remove ${item.name}">×</button>
        </div>
    `).join('');
}

function openCart() {
    cartDrawer.classList.add('open');
    drawerBackdrop.classList.add('open');
    cartDrawer.setAttribute('aria-hidden', 'false');
}

function closeCart() {
    cartDrawer.classList.remove('open');
    drawerBackdrop.classList.remove('open');
    cartDrawer.setAttribute('aria-hidden', 'true');
}

function openProduct(button) {
    selectedProduct = {
        id: button.dataset.id,
        name: button.dataset.name,
        category: button.dataset.category,
        description: button.dataset.description,
        price: button.dataset.price,
        compare: button.dataset.compare,
        image: button.dataset.image,
        rating: Number(button.dataset.rating),
    };

    quantity = 1;
    document.querySelector('#modalQuantity').textContent = quantity;
    document.querySelector('#modalName').textContent = selectedProduct.name;
    document.querySelector('#modalCategory').textContent = selectedProduct.category;
    document.querySelector('#modalDescription').textContent = selectedProduct.description;
    document.querySelector('#modalPrice').textContent = `$${selectedProduct.price}`;
    document.querySelector('#modalCompare').textContent = selectedProduct.compare ? `$${selectedProduct.compare}` : '';
    document.querySelector('#modalImage').src = selectedProduct.image;
    document.querySelector('#modalImage').alt = selectedProduct.name;
    document.querySelector('#modalRating').textContent = '★'.repeat(selectedProduct.rating) + '☆'.repeat(5 - selectedProduct.rating);

    productModal.classList.add('open');
    productModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
}

function closeProduct() {
    productModal.classList.remove('open');
    productModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
}

searchToggle?.addEventListener('click', () => {
    searchPanel.classList.toggle('open');
    if (searchPanel.classList.contains('open')) {
        searchPanel.querySelector('input').focus();
    }
});

document.querySelectorAll('.open-product').forEach((button) => {
    button.addEventListener('click', () => openProduct(button));
});

document.querySelectorAll('[data-add-id]').forEach((button) => {
    button.addEventListener('click', () => addToCart({
        id: button.dataset.addId,
        name: button.dataset.addName,
        price: button.dataset.addPrice,
        image: button.dataset.addImage,
    }));
});

document.querySelectorAll('[data-close-modal]').forEach((button) => {
    button.addEventListener('click', closeProduct);
});

productModal?.addEventListener('click', (event) => {
    if (event.target === productModal) closeProduct();
});

document.querySelector('#decreaseQuantity')?.addEventListener('click', () => {
    quantity = Math.max(1, quantity - 1);
    document.querySelector('#modalQuantity').textContent = quantity;
});

document.querySelector('#increaseQuantity')?.addEventListener('click', () => {
    quantity += 1;
    document.querySelector('#modalQuantity').textContent = quantity;
});

document.querySelector('#modalAdd')?.addEventListener('click', () => {
    if (selectedProduct) addToCart(selectedProduct, quantity);
    closeProduct();
});

document.querySelector('#cartButton')?.addEventListener('click', openCart);
document.querySelector('#closeCart')?.addEventListener('click', closeCart);
drawerBackdrop?.addEventListener('click', closeCart);

cartItems?.addEventListener('click', (event) => {
    const removeButton = event.target.closest('[data-remove-id]');
    if (!removeButton) return;
    cart = cart.filter((item) => item.id !== removeButton.dataset.removeId);
    saveCart();
});

document.querySelector('#checkoutButton')?.addEventListener('click', () => {
    if (!cart.length) return;

    if (document.body.dataset.authenticated !== '1') {
        window.location.href = '/login';
        return;
    }

    const checkoutModal = document.querySelector('#checkoutModal');
    document.querySelector('#checkoutSubtotal').textContent =
        `$${cart.reduce((total, item) => total + (Number(item.price) * item.quantity), 0).toFixed(2)}`;
    closeCart();
    checkoutModal.classList.add('open');
    checkoutModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
});

document.querySelector('#closeCheckout')?.addEventListener('click', () => {
    const checkoutModal = document.querySelector('#checkoutModal');
    checkoutModal.classList.remove('open');
    checkoutModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
});

document.querySelector('#checkoutModal')?.addEventListener('click', (event) => {
    if (event.target === event.currentTarget) {
        event.currentTarget.classList.remove('open');
        event.currentTarget.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }
});

document.querySelector('#checkoutForm')?.addEventListener('submit', (event) => {
    const form = event.currentTarget;
    form.querySelectorAll('[name^="items["]').forEach((input) => input.remove());

    cart.forEach((item, index) => {
        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = `items[${index}][id]`;
        idInput.value = item.id;
        form.appendChild(idInput);

        const quantityInput = document.createElement('input');
        quantityInput.type = 'hidden';
        quantityInput.name = `items[${index}][quantity]`;
        quantityInput.value = item.quantity;
        form.appendChild(quantityInput);
    });

});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeProduct();
        closeCart();
    }
});

renderCart();
