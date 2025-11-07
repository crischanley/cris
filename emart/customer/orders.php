<?php
session_start();
include '../connect.php';
include '../header.php';

// Ensure user is logged in and is a customer
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all orders for the user
$stmt = $con->prepare("
    SELECT id, total_amount, payment_method, status, address, created_at
    FROM orders
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();
?>

<div class="container my-5">
    <h2 class="fw-bold mb-4">📦 My Orders</h2>

    <div id="notifContainer"></div> <!-- AJAX notifications -->

    <?php if ($orders->num_rows === 0): ?>
        <div class="alert alert-info text-center">
            You have not placed any orders yet.
        </div>
        <div class="text-center mt-3">
            <a href="products.php" class="btn btn-primary px-4">
                <i class="bi bi-bag me-2"></i> Start Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center" id="ordersTable">
                <thead class="table-success">
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Total (₱)</th>
                        <th>Payment Method</th>
                        <th>Status</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $orders->fetch_assoc()): ?>
                        <tr id="orderRow-<?= $order['id'] ?>">
                            <td>#<?= $order['id'] ?></td>
                            <td><?= date("M d, Y H:i", strtotime($order['created_at'])) ?></td>
                            <td class="text-success fw-bold">₱<?= number_format($order['total_amount'], 2) ?></td>
                            <td><?= htmlspecialchars($order['payment_method']) ?></td>
                            <td>
                                <?php
                                $status = $order['status'];
                                $badgeClass = match($status) {
                                    'Pending' => 'bg-warning text-dark',
                                    'Processing' => 'bg-info text-dark',
                                    'Completed' => 'bg-success text-white',
                                    'Cancelled' => 'bg-danger text-white',
                                    default => 'bg-secondary text-white',
                                };
                                ?>
                                <span class="badge <?= $badgeClass ?>" id="statusBadge-<?= $order['id'] ?>"><?= htmlspecialchars($status) ?></span>
                            </td>
                            <td><?= htmlspecialchars($order['address']) ?></td>
                            <td>
                                <a href="order_success.php?order_id=<?= $order['id'] ?>" class="btn btn-sm btn-primary mb-1">
                                    <i class="bi bi-eye me-1"></i> View
                                </a>
                                <?php if ($status === 'Pending'): ?>
                                    <button class="btn btn-sm btn-danger cancelOrderBtn" data-order-id="<?= $order['id'] ?>">
                                        <i class="bi bi-x-circle me-1"></i> Cancel
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const cancelButtons = document.querySelectorAll('.cancelOrderBtn');

    cancelButtons.forEach(button => {
        button.addEventListener('click', () => {
            const orderId = button.dataset.orderId;
            if (!confirm('Are you sure you want to cancel this order?')) return;

            fetch('cancel_order.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `order_id=${orderId}`
            })
            .then(response => response.json())
            .then(data => {
                const notifContainer = document.getElementById('notifContainer');
                notifContainer.innerHTML = `<div class="alert alert-${data.success ? 'success' : 'danger'}">${data.message}</div>`;
                if (data.success) {
                    // Update status badge
                    const badge = document.getElementById(`statusBadge-${orderId}`);
                    badge.textContent = 'Cancelled';
                    badge.className = 'badge bg-danger text-white';

                    // Remove cancel button
                    button.remove();
                }
            })
            .catch(err => console.error(err));
        });
    });
});
</script>

<?php include '../footer.php'; ?>
