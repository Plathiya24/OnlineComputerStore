function addToCart(productId) {
    fetch('php/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ product_id: productId, quantity: 1 })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Product added to cart!');
            location.reload();
        } else {
            alert(data.message || 'Failed to add product to cart');
            if (data.redirect) {
                window.location.href = data.redirect;
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to add product to cart');
    });
}

function updateCartQuantity(cartItemId, newQuantity) {
    if (newQuantity < 1) return;

    fetch('php/update_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ cart_item_id: cartItemId, quantity: newQuantity })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Failed to update cart');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to update cart');
    });
}

function removeCartItem(cartItemId) {
    if (!confirm('Remove this item from cart?')) return;

    fetch('php/remove_cart_item.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ cart_item_id: cartItemId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Failed to remove item');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to remove item');
    });
}

function deleteProduct(productId) {
    if (!confirm('Are you sure you want to delete this product?')) return;

    fetch('php/delete_product.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ product_id: productId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Failed to delete product');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to delete product');
    });
}

function filterProducts() {
    const searchQuery = document.getElementById('search').value.toLowerCase();
    const category = document.querySelector('.filter-btn.active').dataset.category;
    const products = document.querySelectorAll('.product-card');
    let visibleCount = 0;

    products.forEach(product => {
        const name = product.dataset.name.toLowerCase();
        const description = product.dataset.description.toLowerCase();
        const productCategory = product.dataset.category;

        const matchesSearch = name.includes(searchQuery) || description.includes(searchQuery);
        const matchesCategory = category === 'all' || productCategory === category;

        if (matchesSearch && matchesCategory) {
            product.style.display = '';
            visibleCount++;
        } else {
            product.style.display = 'none';
        }
    });

    const resultCount = document.getElementById('result-count');
    if (resultCount) {
        resultCount.textContent = `Showing ${visibleCount} product${visibleCount !== 1 ? 's' : ''}`;
    }
}

function setFilter(category) {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
    filterProducts();
}

if (document.getElementById('search')) {
    document.getElementById('search').addEventListener('input', filterProducts);
}
