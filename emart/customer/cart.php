<?php
session_start();
include '../connect.php';
include '../header.php';

// Ensure only logged-in customers can access
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header("Location: ../index.php");
    exit;
}

// Initialize cart if not already set
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    echo "<p>Your cart is empty.</p>";
}
?>

<div class="container my-4">
    <!-- Back button (left aligned) -->
    <div class="mb-3 text-start">
        <a href="/EMart/customer/home.php" class="btn btn-secondary">
            ← Back to Dashboard
        </a>
    </div>

    <!-- Cart heading (centered) -->
    <h2 class="mb-4 fw-bold text-center">🛒 Your Shopping Cart</h2>

    <!-- Cart container (centered) -->
    <div id="cartContainer" class="d-flex justify-content-center">
        <!-- Cart content will be dynamically loaded -->
    </div>
</div>

<!-- Toast container -->
<div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 1100;"></div>

<script>
// Render Cart
function renderCart(cartData) {
    const container = document.getElementById('cartContainer');

    if (!cartData || cartData.items.length === 0) {
        container.innerHTML = `
            <div class="text-center">
                <div class="alert alert-info">Your cart is empty.</div>
                <a href="/EMart/customer/home.php" class="btn btn-success">Continue Shopping</a>
            </div>`;
        updateBadge(0);
        return;
    }

    let total = 0;
    let tableHTML = `
        <div class="table-responsive" style="max-width: 900px;">
            <table class="table table-bordered align-middle text-center mx-auto">
                <thead class="table-success">
                    <tr>
                        <th>Product</th>
                        <th>Price (₱)</th>
                        <th>Quantity</th>
                        <th>Subtotal (₱)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>`;

    cartData.items.forEach(item => {
        const subtotal = item.price * item.quantity;
        total += subtotal;
        tableHTML += `
            <tr data-id="${item.product_id}">
                <td>${item.name}</td>
                <td>${item.price.toFixed(2)}</td>
                <td>${item.quantity}</td>
                <td>${subtotal.toFixed(2)}</td>
                <td>
                    <button class="btn btn-danger btn-sm remove-item" data-id="${item.product_id}">
                        Remove
                    </button>
                </td>
            </tr>`;
    });

    tableHTML += `
                <tr class="table-light fw-bold">
                    <td colspan="3" class="text-end">Total:</td>
                    <td colspan="2" class="text-success">₱${total.toFixed(2)}</td>
                </tr>
                </tbody>
            </table>

            <!-- Action buttons (centered) -->
            <div class="d-flex justify-content-center mt-3 gap-2 flex-wrap">
                <button id="cancelOrderBtn" class="btn btn-outline-danger">Cancel Order</button>
                <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
            </div>
        </div>`;

    container.innerHTML = tableHTML;
    updateBadge(cartData.total_count);
}

// Fetch current cart on load
function loadCart() {
    fetch('cart_ajax.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'fetch_cart=1'
    })
    .then(res => res.json())
    .then(data => renderCart(data.cart));
}

// Remove single item
document.addEventListener('click', function(e) {
    if (e.target && e.target.classList.contains('remove-item')) {
        const productId = e.target.dataset.id;
        fetch('cart_ajax.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `remove_item=1&product_id=${productId}`
        })
        .then(res => res.json())
        .then(data => {
            showToast('🗑️ Item removed from cart', 'danger');
            renderCart(data.cart);
        });
    }
});

// Cancel entire order
document.addEventListener('click', function(e) {
    if (e.target && e.target.id === 'cancelOrderBtn') {
        fetch('cart_ajax.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'clear_cart=1'
        })
        .then(res => res.json())
        .then(data => {
            showToast('🧹 Cart cleared', 'warning');
            renderCart(data.cart);
        });
    }
});

// Toast function
function showToast(message, type='success') {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-bg-${type} border-0 show mb-2`;
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;
    container.appendChild(toast);
    setTimeout(() => { toast.remove(); }, 3000);
}

// Update cart badge
function updateBadge(count) {
    const badge = document.getElementById('cartBadge');
    if (badge) {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
    }
}

// Initial load
loadCart();
</script>

<?php include '../footer.php'; ?>
