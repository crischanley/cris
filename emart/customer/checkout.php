<?php
session_start();
include '../connect.php';
include '../header.php';

// Ensure only customers can access
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's address
$user_stmt = $con->prepare("SELECT address FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_address = $user_stmt->get_result()->fetch_assoc()['address'] ?? '';
$user_stmt->close();

// ✅ Fetch cart items from session (not DB)
$cart_items = $_SESSION['cart'] ?? [];
$total = 0;

foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

$msg = '';
$showModal = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $address = trim($_POST['address']);
    $payment_method = $_POST['payment_method'];

    if (empty($cart_items)) {
        $msg = '<div class="alert alert-warning">Your cart is empty!</div>';
    } elseif (empty($address)) {
        $msg = '<div class="alert alert-warning">Please provide a delivery address.</div>';
    } else {
        $con->begin_transaction();
        try {
            // Update address if changed
            $update_stmt = $con->prepare("UPDATE users SET address = ? WHERE id = ?");
            $update_stmt->bind_param("si", $address, $user_id);
            $update_stmt->execute();

            // Insert new order
            $status = 'Pending';
            $order_stmt = $con->prepare("
                INSERT INTO orders (user_id, total_amount, address, payment_method, status, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())
            ");
            $order_stmt->bind_param("idsss", $user_id, $total, $address, $payment_method, $status);
            $order_stmt->execute();
            $order_id = $con->insert_id;

            // Insert order items + update product stock
            $detail_stmt = $con->prepare("
                INSERT INTO order_items (order_id, product_id, quantity, price, subtotal)
                VALUES (?, ?, ?, ?, ?)
            ");
            $update_stock = $con->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

            foreach ($cart_items as $product_id => $item) {
                $qty = $item['quantity'];
                $price = $item['price'];
                $subtotal = $price * $qty;

                $detail_stmt->bind_param("iiidd", $order_id, $product_id, $qty, $price, $subtotal);
                $detail_stmt->execute();

                $update_stock->bind_param("ii", $qty, $product_id);
                $update_stock->execute();
            }

            // ✅ Clear session cart
            unset($_SESSION['cart']);

            $con->commit();
            $showModal = true;
        } catch (Exception $e) {
            $con->rollback();
            $msg = '<div class="alert alert-danger">Order failed: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    }
}
?>

<div class="container my-5">
    <?= $msg ?>

    <a href="cart.php" class="btn btn-secondary mb-3">← Back to Cart</a>
    <h2 class="fw-bold mb-4">🧾 Checkout</h2>

    <form method="POST" class="card shadow p-4 border-0">
        <h5 class="fw-bold mb-3">Shipping Information</h5>
        <div class="mb-3">
            <label for="address" class="form-label">Delivery Address</label>
            <textarea name="address" id="address" rows="3" class="form-control" required><?= htmlspecialchars($user_address) ?></textarea>
        </div>

        <h5 class="fw-bold mt-4 mb-3">Payment Method</h5>
        <select name="payment_method" class="form-select mb-3" required>
            <option value="Cash on Delivery">Cash on Delivery</option>
            <option value="Gcash">Gcash</option>
            <option value="Credit Card">Credit Card</option>
        </select>

        <h5 class="fw-bold mt-4 mb-3">Order Summary</h5>
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-success">
                    <tr>
                        <th>Product</th>
                        <th>Price (₱)</th>
                        <th>Qty</th>
                        <th>Subtotal (₱)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($cart_items)): ?>
                        <?php foreach ($cart_items as $item): ?>
                            <?php $subtotal = $item['price'] * $item['quantity']; ?>
                            <tr>
                                <td><?= htmlspecialchars($item['name']); ?></td>
                                <td><?= number_format($item['price'], 2); ?></td>
                                <td><?= $item['quantity']; ?></td>
                                <td><?= number_format($subtotal, 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="fw-bold table-light">
                            <td colspan="3" class="text-end">Total:</td>
                            <td class="text-success">₱<?= number_format($total, 2); ?></td>
                        </tr>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center text-muted">Your cart is empty.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="text-end mt-4">
            <button type="submit" name="place_order" class="btn btn-primary px-4">
                <i class="bi bi-bag-check me-2"></i>Confirm & Place Order
            </button>
        </div>
    </form>
</div>

<?php if ($showModal): ?>
<div class="modal fade" id="orderSuccessModal" tabindex="-1" aria-labelledby="orderSuccessLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title w-100" id="orderSuccessLabel">🎉 Congratulations!</h5>
            </div>
            <div class="modal-body py-4">
                <p class="fs-5 mb-3">Your order has been placed successfully!</p>
                <p class="text-muted">You will be redirected to the home page shortly...</p>
                <a href="home.php" class="btn btn-success mt-3 px-4">
                    <i class="bi bi-house-door me-2"></i>Go to Home Now
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const successModal = new bootstrap.Modal(document.getElementById("orderSuccessModal"));
    successModal.show();
    setTimeout(() => { window.location.href = "home.php"; }, 3000);
});
</script>
<?php endif; ?>

<?php include '../footer.php'; ?>
