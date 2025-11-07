<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// Export CSV if requested
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    ob_clean();
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="sales_report.csv"');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['Date', 'Total Sales']);

    $sales = $con->query('SELECT DATE(created_at) as date, SUM(total) as total FROM orders GROUP BY DATE(created_at) ORDER BY date DESC');

    if ($sales && $sales->num_rows > 0) {
        while ($row = $sales->fetch_assoc()) {
            fputcsv($out, [$row['date'], $row['total']]);
        }
    } else {
        fputcsv($out, ['No data available', '0']);
    }

    fclose($out);
    exit;
}

// Include header after export
include '../header.php';

// Fetch sales data
$sales = $con->query('SELECT DATE(created_at) as date, SUM(total) as total FROM orders GROUP BY DATE(created_at) ORDER BY date DESC');
?>

<style>
/* Sidebar and main content styles */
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
        <li class="nav-item mb-2"><a href="orders.php"><i class="bi bi-cart4 me-2"></i> Orders</a></li>
        <li class="nav-item mb-2"><a href="users.php"><i class="bi bi-people me-2"></i> Users</a></li>
        <li class="nav-item mb-2"><a href="reports.php" class="fw-bold"><i class="bi bi-bar-chart-line me-2"></i> Sales Reports</a></li>
        <li class="nav-item mt-3">
            <a href="../logout.php" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
        </li>
    </ul>
</nav>

<!-- Main content -->
<div id="main-content">
    <div class="container mt-4">
        <h3>Sales Reports</h3>
        <a href="?export=csv" class="btn btn-success mb-3">Export CSV</a>

        <?php if ($sales && $sales->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Date</th>
                            <th>Total Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($r = $sales->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['date']); ?></td>
                            <td>₱<?php echo number_format($r['total'], 2); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                No sales data available.
            </div>
        <?php endif; ?>

        <a href="index.php" class="btn btn-secondary mt-3">← Back to Dashboard</a>
    </div>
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
if ($sales) $sales->free();
include '../footer.php'; 
?>
