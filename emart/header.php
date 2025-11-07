<?php
// -------------------------
// START SESSION & PAGE SETUP
// -------------------------

// ✅ Start output buffering to prevent "headers already sent" warnings
if (session_status() === PHP_SESSION_NONE) {
    ob_start();
    session_start();
}

// Use absolute path for database connection (Solution 1)
$root = $_SERVER['DOCUMENT_ROOT'] . '/EMart/';
include_once $root . 'connect.php';

// Set default page title if not already set
$pageTitle = $pageTitle ?? 'Dashboard';

// Detect user type based on current path
$currentPath = $_SERVER['PHP_SELF'];
$isAdmin = strpos($currentPath, '/admin/') !== false;
$isCustomer = strpos($currentPath, '/customer/') !== false;

// Set brand links and subtitle
if ($isAdmin) {
    $brandLink = '../admin/index.php';
    $brandSubtitle = 'Admin Panel';
    $footerLabel = 'E-Mart Admin Panel';
} elseif ($isCustomer) {
    $brandLink = '../customer/home.php'; 
    $brandSubtitle = 'Customer Panel';
    $footerLabel = 'E-Mart Customer Portal';
} else {
    $brandLink = 'index.php';
    $brandSubtitle = 'E-Mart';
    $footerLabel = 'E-Mart';
}

// Count total items in cart (for customers)
$cart_count = 0;
if ($isCustomer && isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cart_count = array_sum(array_column($_SESSION['cart'], 'quantity'));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?= htmlspecialchars($pageTitle) ?></title>

<!-- Bootstrap CSS & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root {
  --brand-gradient: linear-gradient(135deg, #007bff, #00c6a7);
  --navbar-text: #ffffff;
  --navbar-shadow: rgba(0, 0, 0, 0.1);
}
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(to bottom right, #e0f7fa, #f1f8ff);
  color: #212529;
  margin: 0;
  min-height: 100vh;
  padding-top: 60px;
  transition: background 0.3s, color 0.3s;
}
.navbar {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  z-index: 1000;
  background: var(--brand-gradient) !important;
  box-shadow: 0 4px 10px var(--navbar-shadow);
}
.navbar-brand {
  font-weight: 700;
  color: var(--navbar-text) !important;
  display: flex;
  align-items: center;
  gap: 8px;
}
.navbar-subtitle {
  font-size: 0.85rem;
  color: rgba(255,255,255,0.85);
  display: block;
  margin-top: -4px;
}
.navbar-nav .nav-link {
  color: rgba(255,255,255,0.9) !important;
  font-weight: 500;
  transition: color 0.3s ease;
}
.navbar-nav .nav-link:hover { color: #fff !important; text-decoration: underline; }
.dark-toggle {
  border: none; background: transparent; font-size: 1.5rem; color: #fff; cursor: pointer; transition: transform 0.2s;
}
.dark-toggle:hover { transform: scale(1.1); }
.cart-icon { position: relative; display: inline-block; color: #fff; font-size: 1.5rem; transition: transform 0.2s ease; }
.cart-icon:hover { transform: scale(1.1); }
.cart-badge {
  position: absolute; top: -8px; right: -10px;
  background: red; color: white; font-size: 0.75rem; font-weight: bold;
  border-radius: 50%; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;
}
body.dark-mode {
  background: linear-gradient(135deg, #001f3f, #003f2f);
  color: #f8f9fa;
}
body.dark-mode .navbar { background: linear-gradient(135deg, #004080, #006666) !important; }
</style>
</head>

<body>
<nav class="navbar navbar-expand-lg px-3">
  <div class="container-fluid">
    <!-- Brand -->
    <a class="navbar-brand" href="<?= htmlspecialchars($brandLink) ?>">
      <i class="bi bi-bag-check-fill"></i>
      E-Mart
      <span class="navbar-subtitle"><?= htmlspecialchars($brandSubtitle) ?></span>
    </a>
    <!-- Hamburger -->
    <button class="navbar-toggler border-0 bg-transparent text-light" type="button" 
      data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" 
      aria-expanded="false" aria-label="Toggle navigation">
      <i class="bi bi-list fs-1"></i>
    </button>
    <!-- Navbar Links & Icons -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <!-- Left links -->
      <ul class="navbar-nav me-auto mt-2 mt-lg-0">
        <?php if ($isAdmin): ?>
          <li class="nav-item"><a class="nav-link" href="../admin/index.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="../admin/products.php">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="../admin/orders.php">Orders</a></li>
          <li class="nav-item"><a class="nav-link" href="../admin/users.php">Users</a></li>
          <li class="nav-item"><a class="nav-link" href="../admin/reports.php">Reports</a></li>
        <?php elseif ($isCustomer): ?>
          <li class="nav-item"><a class="nav-link" href="../customer/home.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="../customer/products.php">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="../customer/orders.php">Orders</a></li>
          <li class="nav-item"><a class="nav-link" href="../customer/profile.php">Profile</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <?php endif; ?>
      </ul>
      <!-- Right Icons -->
      <div class="d-flex justify-content-center align-items-center mt-2 mt-lg-0 gap-4 me-3">
        <!-- Cart -->
        <?php if ($isCustomer): ?>
          <a href="/EMart/customer/cart.php" class="position-relative text-white" title="Cart">
            <i class="bi bi-cart-fill fs-4"></i>
            <span id="cartBadge" 
                  class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                  style="display:<?= $cart_count > 0 ? 'flex' : 'none' ?>;">
                <?= $cart_count ?>
            </span>
          </a>
        <?php endif; ?>
        <a href="../contact.php" class="text-white" title="Contact Us">
          <i class="bi bi-envelope-fill fs-5"></i>
        </a>
        <!-- Dark Mode -->
        <button id="darkToggle" class="dark-toggle" title="Toggle Dark Mode">
          <i class="bi bi-moon"></i>
        </button>
        <!-- Logout -->
        <?php if (isset($_SESSION['user_id'])): ?>
          <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// 🌙 Dark Mode Toggle
const toggleBtn = document.getElementById('darkToggle');
const body = document.body;
if (localStorage.getItem('dark-mode') === 'true') {
  body.classList.add('dark-mode');
  toggleBtn.innerHTML = '<i class="bi bi-sun"></i>';
}
toggleBtn.addEventListener('click', () => {
  body.classList.toggle('dark-mode');
  const isDark = body.classList.contains('dark-mode');
  localStorage.setItem('dark-mode', isDark);
  toggleBtn.innerHTML = isDark ? '<i class="bi bi-sun"></i>' : '<i class="bi bi-moon"></i>';
});

// 🛒 Cart Badge Dynamic Update
function updateCartBadge() {
  fetch('../customer/cart_count.php')
    .then(response => response.json())
    .then(data => {
      const badge = document.getElementById('cartBadge');
      if (data.count > 0) {
        badge.style.display = 'flex';
        badge.textContent = data.count;
      } else {
        badge.style.display = 'none';
      }
    })
    .catch(err => console.error('Cart count error:', err));
}

// Update badge immediately & optionally every 5s
updateCartBadge();
setInterval(updateCartBadge, 5000);
</script>
</body>
</html>
