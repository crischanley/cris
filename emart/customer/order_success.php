<?php
session_start();
include '../connect.php';
include '../header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Validate order ownership
$order_stmt = $con->prepare("
    SELECT * FROM orders 
    WHERE id = ? AND user_id = ?
");
$order_stmt->bind_param("ii", $order_id, $user_id);
$order_stmt->execute();
$order = $order_stmt->get_result()->fetch_assoc();
$order_stmt->close();

if (!$order) {
    echo "<div class='container mt-5 text-center'>
            <div class='alert alert-danger'>Invalid or unauthorized order access.</div>
            <a href='home.php' class='btn btn-primary'>Return Home</a>
          </div>";
    include '../footer.php';
    exit;
}

// Fetch order items
$item_stmt = $con->prepare("
    SELECT oi.*, p.name 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$item_stmt->bind_param("i", $order_id);
$item_stmt->execute();
$items = $item_stmt->get_result();
$item_stmt->close();
?>

<div class="container my-5">
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-success text-white text-center py-3">
            <h3 class="mb-0">🎉 Order Placed Successfully!</h3>
        </div>
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <p class="fs-5 mb-1">Thank you for your purchase, <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Customer') ?></strong>!</p>
                <p class="text-muted">Your order has been received and is now being processed.</p>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <h5 class="fw-bold">Order Details</h5>
                    <p><strong>Order ID:</strong> #<?= $order['id'] ?></p>
                    <p><strong>Status:</strong> <span class="badge bg-warning text-dark"><?= htmlspecialchars($order['status']) ?></span></p>
                    <p><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
                    <p><strong>Placed On:</strong> <?= htmlspecialchars($order['created_at']) ?></p>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold">Delivery Information</h5>
                    <p><?= nl2br(htmlspecialchars($order['address'])) ?></p>
                </div>
            </div>

            <h5 class="fw-bold mb-3">🛍️ Order Summary</h5>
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
                        <?php 
                        $grandTotal = 0;
                        while ($item = $items->fetch_assoc()):
                            $grandTotal += $item['subtotal'];
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= number_format($item['price'], 2) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= number_format($item['subtotal'], 2) ?></td>
                        </tr>
                        <?php endwhile; ?>
                        <tr class="fw-bold table-light">
                            <td colspan="3" class="text-end">Total:</td>
                            <td class="text-success">₱<?= number_format($grandTotal, 2) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="text-center mt-4">
                <a href="home.php" class="btn btn-success px-4 me-2">
                    <i class="bi bi-house-door me-1"></i> Go to Home
                </a>
                <a href="home.php" class="btn btn-outline-primary px-4">
                    <i class="bi bi-bag me-1"></i> Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
