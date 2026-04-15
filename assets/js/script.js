// ============== Utility Functions ==============

function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.textContent = message;
    
    const container = document.querySelector('.container') || document.body;
    container.insertBefore(notification, container.firstChild);
    
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

function formatPrice(price) {
    return '৳ ' + parseFloat(price).toLocaleString('en-BD', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

// ============== Cart Functions ==============

function updateCartCount() {
    fetch('includes/get_cart_count.php')
        .then(response => response.json())
        .then(data => {
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                cartCount.textContent = data.count;
            }
        });
}

function addToCart(productId) {
    const quantityInput = document.querySelector(`input[data-product-id="${productId}"]`);
    const quantity = quantityInput ? parseInt(quantityInput.value) : 1;
    
    fetch('includes/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Product added to cart!', 'success');
            updateCartCount();
        } else {
            showNotification(data.message || 'Failed to add to cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred', 'error');
    });
}

function removeCartItem(cartId) {
    if (confirm('Are you sure you want to remove this item?')) {
        fetch('includes/remove_from_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `cart_id=${cartId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                showNotification('Failed to remove item', 'error');
            }
        });
    }
}

function updateQuantity(cartId, newQuantity) {
    if (newQuantity < 1) {
        removeCartItem(cartId);
        return;
    }
    
    fetch('includes/update_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `cart_id=${cartId}&quantity=${newQuantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            showNotification('Failed to update quantity', 'error');
        }
    });
}

// ============== Search Functions ==============

function performSearch() {
    const searchInput = document.querySelector('.search-bar input');
    const searchQuery = encodeURIComponent(searchInput.value);
    
    if (searchQuery.length > 0) {
        window.location.href = `search.php?q=${searchQuery}`;
    }
}

// Allow search on Enter key press
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('.search-bar input');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
    }
    
    // Update cart count on load
    updateCartCount();
});

// ============== Product Filters ==============

function filterByCategory(categoryId) {
    if (categoryId === 0) {
        window.location.href = 'shop.php';
    } else {
        window.location.href = `shop.php?category=${categoryId}`;
    }
}

function sortProducts(sortBy) {
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set('sort', sortBy);
    window.location.href = window.location.pathname + '?' + urlParams.toString();
}

// ============== Form Validation ==============

function validateLoginForm() {
    const username = document.querySelector('input[name="username"]').value.trim();
    const password = document.querySelector('input[name="password"]').value.trim();
    
    if (!username || !password) {
        showNotification('Please fill in all fields', 'error');
        return false;
    }
    
    return true;
}

function validateRegisterForm() {
    const username = document.querySelector('input[name="username"]').value.trim();
    const email = document.querySelector('input[name="email"]').value.trim();
    const password = document.querySelector('input[name="password"]').value.trim();
    const confirmPassword = document.querySelector('input[name="confirm_password"]').value.trim();
    
    if (!username || !email || !password || !confirmPassword) {
        showNotification('Please fill in all fields', 'error');
        return false;
    }
    
    if (password !== confirmPassword) {
        showNotification('Passwords do not match', 'error');
        return false;
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        showNotification('Please enter a valid email address', 'error');
        return false;
    }
    
    if (password.length < 6) {
        showNotification('Password must be at least 6 characters long', 'error');
        return false;
    }
    
    return true;
}

function validateCheckoutForm() {
    const phone = document.querySelector('input[name="phone"]').value.trim();
    const address = document.querySelector('textarea[name="address"]').value.trim();
    const city = document.querySelector('input[name="city"]').value.trim();
    const zipcode = document.querySelector('input[name="zipcode"]').value.trim();
    
    if (!phone || !address || !city || !zipcode) {
        showNotification('Please fill in all shipping details', 'error');
        return false;
    }
    
    return true;
}

// ============== Quantity Selector ==============

function increaseQuantity(inputId) {
    const input = document.getElementById(inputId);
    input.value = parseInt(input.value) + 1;
    updateQuantityInput(inputId);
}

function decreaseQuantity(inputId) {
    const input = document.getElementById(inputId);
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
        updateQuantityInput(inputId);
    }
}

function updateQuantityInput(inputId) {
    const input = document.getElementById(inputId);
    if (input.value < 1) {
        input.value = 1;
    }
}

// ============== Image Preview ==============

function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    const file = input.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}

// ============== Modal Functions ==============

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'block';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'none';
    }
}

// Close modal when clicking outside of it
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
};

// ============== Admin Functions ==============

function deleteProduct(productId) {
    if (confirm('Are you sure you want to delete this product?')) {
        fetch('process_delete_product.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Product deleted successfully', 'success');
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                showNotification('Failed to delete product', 'error');
            }
        });
    }
}

function updateOrderStatus(orderId, status) {
    fetch('process_update_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `order_id=${orderId}&status=${status}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Order status updated successfully', 'success');
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showNotification('Failed to update order status', 'error');
        }
    });
}

function deleteUser(userId) {
    if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        fetch('process_delete_user.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `user_id=${userId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('User deleted successfully', 'success');
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                showNotification('Failed to delete user', 'error');
            }
        });
    }
}

// ============== Chart Initialization ==============

function initializeCharts() {
    // This will be used if you want to add Chart.js for dashboard analytics
    // Include Chart.js library first
}
