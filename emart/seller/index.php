<?php 
session_start(); 
require '../connect.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') { 
    header('Location: ../index.php'); 
    exit; 
}

// Handle Approve / Cancel actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['action'])) {
    $orderId = (int)$_POST['order_id'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        $stmt = $con->prepare("UPDATE orders SET status='Processing' WHERE id=? AND status='Pending'");
        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        $stmt->close();
    } elseif ($action === 'cancel') {
        $stmt = $con->prepare("UPDATE orders SET status='Cancelled' WHERE id=? AND status='Pending'");
        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        $stmt->close();
    }

    // Refresh page to reflect updated status
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$totalUsers = $con->query("SELECT COUNT(*) as count FROM users WHERE user_type='customer'")
    ->fetch_assoc()['count'];

$totalOrders = $con->query("SELECT COUNT(*) as count FROM orders")
    ->fetch_assoc()['count'];

$totalProducts = $con->query("SELECT COUNT(*) as count FROM products")
    ->fetch_assoc()['count'];

$totalRevenue = $con->query("SELECT SUM(total) as sum FROM orders WHERE status='delivered'")
    ->fetch_assoc()['sum'] ?? 0;

$pageTitle = "Admin Dashboard"; 
include '../header.php'; 
?> 

<style>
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
    transform: translateX(0); /* visible by default */
}
#sidebar.hidden {
    transform: translateX(-100%);
}
#sidebar a {
    display: block;
    padding: 10px 15px;
    color: var(--text-color);
    text-decoration: none;
    border-radius: 8px;
    transition: background 0.2s;
}
#sidebar a:hover {
    background: rgba(0,0,0,0.05);
}
#main-content {
    margin-left: 250px;
    padding: 30px;
    transition: margin-left 0.3s ease;
}
#main-content.full {
    margin-left: 0;
}
/* MEDIA QUERY for small devices - hide sidebar by default */
@media (max-width: 768px) {
    #sidebar {
        transform: translateX(-100%);
    }
    #sidebar.hidden {
        transform: translateX(-100%);
    }
    #main-content {
        margin-left: 0;
        padding: 15px;
    }
    #main-content.full {
        margin-left: 0;
    }
}
.card {
    border-radius: 12px;
    border: 1px solid var(--border-color);
    transition: all 0.2s ease;
}
.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}
</style>

<nav id="sidebar">
    <h4 class="text-center fw-bold mb-4 border-bottom pb-2">Seller Panel</h4>
    <ul class="nav flex-column px-2">
        <li class="nav-item mb-2"><a href="index.php"><i class="bi bi-house-door me-2"></i> Dashboard</a></li>
        <li class="nav-item mb-2"><a href="products.php"><i class="bi bi-box-seam me-2"></i> Products</a></li>
        <li class="nav-item mb-2"><a href="orders.php"><i class="bi bi-cart4 me-2"></i> Orders</a></li>
        <li class="nav-item mb-2"><a href="users.php"><i class="bi bi-people me-2"></i> Users</a></li>
        <li class="nav-item mb-2"><a href="reports.php"><i class="bi bi-bar-chart-line me-2"></i> Reports</a></li>
        <li class="nav-item mt-3">
            <a href="../logout.php" class="btn btn-danger w-100">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </li>
    </ul>
</nav>

<div id="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <button id="toggleSidebar" class="btn btn-outline-primary d-md-none">
                <i class="bi bi-list"></i>
            </button>
            <h2 class="fw-bold mb-0">Dashboard</h2>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-3 col-sm-6">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5><i class="bi bi-box-seam me-2"></i>Products</h5>
                    <h3><?php echo $totalProducts; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5><i class="bi bi-people me-2"></i>Users</h5>
                    <h3><?php echo $totalUsers; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5><i class="bi bi-cart4 me-2"></i>Orders</h5>
                    <h3><?php echo $totalOrders; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h5><i class="bi bi-currency-dollar me-2"></i>Revenue</h5>
                    <h3>₱<?php echo number_format($totalRevenue, 2); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders with Approve/Cancel -->
    <div class="card mt-4">
        <div class="card-header fw-bold border-bottom">Recent Orders</div>
        <div class="card-body">
            <?php 
            $recent_orders_stmt = $con->prepare("
                SELECT o.id, o.total, o.status, u.first_name, u.last_name 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                ORDER BY o.created_at DESC 
                LIMIT 5
            ");
            $recent_orders_stmt->execute();
            $recent_orders = $recent_orders_stmt->get_result();
            ?>

            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($recent_orders->num_rows > 0) {
                        while ($order = $recent_orders->fetch_assoc()) {
                            $status_class = match($order['status']) {
                                'Pending' => 'warning',
                                'Processing' => 'info',
                                'Shipped' => 'primary',
                                'Delivered' => 'success',
                                'Cancelled' => 'danger',
                                default => 'secondary'
                            };

                            echo '<tr>';
                            echo '<td>#' . htmlspecialchars($order['id']) . '</td>';
                            echo '<td>' . htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) . '</td>';
                            echo '<td>₱' . number_format($order['total'], 2) . '</td>';
                            echo '<td><span class="badge bg-' . $status_class . '">' . htmlspecialchars($order['status']) . '</span></td>';

                            // Actions Column
                            echo '<td>';
                            if ($order['status'] === 'Pending') {
                                echo '<form method="POST" style="display:inline-block;">';
                                echo '<input type="hidden" name="order_id" value="' . htmlspecialchars($order['id']) . '">';
                                echo '<button type="submit" name="action" value="approve" class="btn btn-success btn-sm me-1">Approve</button>';
                                echo '<button type="submit" name="action" value="cancel" class="btn btn-danger btn-sm">Cancel</button>';
                                echo '</form>';
                            } else {
                                echo '-';
                            }
                            echo '</td>';

                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="5" class="text-center">No recent orders found.</td></tr>';
                    }
                    $recent_orders_stmt->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="text-center mt-4 text-muted small">
        &copy; <?php echo date('Y'); ?> E-Mart Admin Panel
    </footer>
</div>

<script>
const sidebar = document.getElementById('sidebar');
const toggleBtn = document.getElementById('toggleSidebar');
const mainContent = document.getElementById('main-content');

toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('hidden');
    mainContent.classList.toggle('full');
});
</script>

</body>
</html>
