<?php
session_start();
include '../connect.php';

// Restrict access to admins only
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    echo "<p>Access denied. Admins only.</p>";
    exit;
}

// Fetch orders
$res = $con->query('SELECT o.*, u.email FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.created_at DESC');

// Dashboard stats (optional, like in your seller panel)
$totalUsers = $con->query("SELECT COUNT(*) as count FROM users WHERE user_type='customer'")->fetch_assoc()['count'];
$totalOrders = $con->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$totalProducts = $con->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$totalRevenue = $con->query("SELECT SUM(total) as sum FROM orders WHERE status='Delivered'")->fetch_assoc()['sum'] ?? 0;

$pageTitle = "Manage Orders";
include '../header.php';
?>

<style>
/* Sidebar and main content styles (same as your dashboard) */
#sidebar {
    width: 250px;
    background-color: var(--sidebar-bg);
    color: var(--text-color);
    border-right: 1px solid var(--border-color);
    min-height: 100vh;
    position: fixed;
    top: 56px;
    left: 0;
    padding-top: 20px;
    transition: transform 0.3s ease;
}
#sidebar.hidden { transform: translateX(-100%); }
#sidebar a { display: block; padding: 10px 15px; color: var(--text-color); text-decoration: none; border-radius: 8px; transition: background 0.2s; }
#sidebar a:hover { background: rgba(0,0,0,0.05); }
#main-content { margin-left: 250px; padding: 30px; transition: margin-left 0.3s ease; }
#main-content.full { margin-left: 0; }
@media (max-width: 768px) {
    #sidebar { transform: translateX(-100%); }
    #main-content { margin-left: 0; padding: 15px; }
}
</style>

<!-- Sidebar -->
<nav id="sidebar">
    <h4 class="text-center fw-bold mb-4 border-bottom pb-2">Seller Panel</h4>
    <ul class="nav flex-column px-2">
        <li class="nav-item mb-2"><a href="index.php"><i class="bi bi-house-door me-2"></i> Dashboard</a></li>
        <li class="nav-item mb-2"><a href="products.php"><i class="bi bi-box-seam me-2"></i> Products</a></li>
        <li class="nav-item mb-2"><a href="orders.php" class="fw-bold"><i class="bi bi-cart4 me-2"></i> Orders</a></li>
        <li class="nav-item mb-2"><a href="users.php"><i class="bi bi-people me-2"></i> Users</a></li>
        <li class="nav-item mb-2"><a href="reports.php"><i class="bi bi-bar-chart-line me-2"></i> Reports</a></li>
        <li class="nav-item mt-3">
            <a href="../logout.php" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
        </li>
    </ul>
</nav>

<!-- Main content -->
<div id="main-content">
    <h3 class="mb-4">Manage Orders</h3>

    <?php if ($res && $res->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Address</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($o = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $o['id']; ?></td>
                        <td><?php echo htmlspecialchars($o['email']); ?></td>
                        <td>₱<?php echo number_format($o['total'], 2); ?></td>
                        <td>
                            <span class="badge 
                                <?php 
                                $status_class = [
                                    'Pending' => 'bg-warning',
                                    'Processing' => 'bg-info',
                                    'Shipped' => 'bg-primary',
                                    'Delivered' => 'bg-success',
                                    'Cancelled' => 'bg-danger'
                                ];
                                echo $status_class[$o['status']] ?? 'bg-secondary';
                                ?>">
                                <?php echo htmlspecialchars($o['status']); ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($o['address']); ?></td>
                        <td><?php echo date('M j, Y g:i A', strtotime($o['created_at'])); ?></td>
                        <td>
                            <a href="order_details.php?id=<?php echo $o['id']; ?>" class="btn btn-sm btn-info">View</a>
                            <a href="print_receipt.php?id=<?php echo $o['id']; ?>" target="_blank" class="btn btn-sm btn-primary">Print</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No orders found.</div>
    <?php endif; ?>

    <a href="index.php" class="btn btn-secondary mt-3">← Back to Dashboard</a>
</div>

<script>
const sidebar = document.getElementById('sidebar');
const mainContent = document.getElementById('main-content');
document.getElementById('toggleSidebar')?.addEventListener('click', () => {
    sidebar.classList.toggle('hidden');
    mainContent.classList.toggle('full');
});
</script>

<?php
if ($res) $res->free();
include '../footer.php';
?>
