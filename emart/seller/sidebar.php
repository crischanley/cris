<?php
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../index.php");
    exit;
}
?>

<div class="sidebar text-white">
  <div class="sidebar-header p-3 border-bottom">
    <h4 class="mb-0">
      <i class="fas fa-store me-2"></i> E-Mart
    </h4>
    <small class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['first_name'] ?? 'Admin'); ?></small>
  </div>

  <nav class="sidebar-nav p-3">
    <ul class="nav nav-pills flex-column">
      <li class="nav-item mb-2">
        <a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
          <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </a>
      </li>
      <li class="nav-item mb-2">
        <a href="products.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
          <i class="fas fa-box me-2"></i> Products
        </a>
      </li>
      <li class="nav-item mb-2">
        <a href="product_form.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'product_form.php' ? 'active' : ''; ?>">
          <i class="fas fa-plus-circle me-2"></i> Add Product
        </a>
      </li>
      <li class="nav-item mb-2">
        <a href="orders.php" class="nav-link position-relative <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
          <i class="fas fa-shopping-cart me-2"></i> Orders
          <?php
          $pending_stmt = $con->prepare("SELECT COUNT(*) as pending_count FROM orders WHERE status = 'pending'");
          $pending_stmt->execute();
          $pending_result = $pending_stmt->get_result();
          $pending_count = $pending_result->fetch_assoc()['pending_count'];
          $pending_stmt->close();
          if ($pending_count > 0): ?>
          <span class="badge bg-danger position-absolute end-0 me-3"><?php echo $pending_count; ?></span>
          <?php endif; ?>
        </a>
      </li>
      <li class="nav-item mb-2">
        <a href="users.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
          <i class="fas fa-users me-2"></i> Users
        </a>
      </li>
      <li class="nav-item mb-2">
        <a href="reports.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>">
          <i class="fas fa-chart-bar me-2"></i> Reports
        </a>
      </li>
    </ul>

    <div class="sidebar-stats mt-4 p-3 border rounded">
      <h6 class="text-muted mb-3">Quick Stats</h6>
      <?php
      $products_stmt = $con->prepare("SELECT COUNT(*) as total_products FROM products");
      $products_stmt->execute();
      $total_products = $products_stmt->get_result()->fetch_assoc()['total_products'];
      $products_stmt->close();

      $users_stmt = $con->prepare("SELECT COUNT(*) as total_users FROM users");
      $users_stmt->execute();
      $total_users = $users_stmt->get_result()->fetch_assoc()['total_users'];
      $users_stmt->close();

      $today_orders_stmt = $con->prepare("SELECT COUNT(*) as today_orders FROM orders WHERE DATE(created_at) = CURDATE()");
      $today_orders_stmt->execute();
      $today_orders = $today_orders_stmt->get_result()->fetch_assoc()['today_orders'];
      $today_orders_stmt->close();
      ?>

      <div class="stat-item mb-2">
        <small class="text-muted">Total Products</small>
        <div class="fw-bold"><?php echo $total_products; ?></div>
      </div>
      <div class="stat-item mb-2">
        <small class="text-muted">Total Users</small>
        <div class="fw-bold"><?php echo $total_users; ?></div>
      </div>
      <div class="stat-item">
        <small class="text-muted">Today's Orders</small>
        <div class="fw-bold"><?php echo $today_orders; ?></div>
      </div>
    </div>

    <div class="sidebar-links mt-4">
      <ul class="nav nav-pills flex-column">
        <li class="nav-item">
          <a href="../index.php" class="nav-link" target="_blank">
            <i class="fas fa-external-link-alt me-2"></i> View Site
          </a>
        </li>
        <li class="nav-item">
          <a href="../logout.php" class="nav-link text-danger">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </nav>
</div>

<style>
.sidebar {
  width: 280px;
  background-color: var(--sidebar-bg);
  color: var(--text-color);
  min-height: 100vh;
  border-right: 1px solid var(--border-color);
  transition: background 0.3s, color 0.3s;
}

.sidebar .nav-link {
  border-radius: 0.375rem;
  padding: 0.75rem 1rem;
  color: var(--text-color);
  transition: all 0.3s ease;
}

.sidebar .nav-link:hover {
  background-color: rgba(13, 110, 253, 0.1);
  transform: translateX(5px);
}

.sidebar .nav-link.active {
  background-color: #0d6efd !important;
  color: #fff !important;
}

.sidebar .text-muted {
  color: var(--text-color) !important;
  opacity: 0.7;
}

.sidebar .stat-item {
  padding: 0.5rem 0;
  border-bottom: 1px solid var(--border-color);
}

.sidebar .stat-item:last-child {
  border-bottom: none;
}

.sidebar-stats {
  background-color: var(--card-bg);
  transition: background 0.3s, color 0.3s;
}

@media (max-width: 768px) {
  .sidebar {
    width: 100%;
    min-height: auto;
  }
}
</style>
