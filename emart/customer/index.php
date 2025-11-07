<?php
require_once '../connect.php';
require_once '../header.php';
?>

<div class="container my-5">
  <h2 class="mb-4 fw-semibold">Welcome, <?php echo $_SESSION['fullname'] ?? 'Customer'; ?>!</h2>

  <div class="row g-4">
    <div class="col-md-3">
      <div class="card text-center text-white" style="background: linear-gradient(135deg,#667eea,#764ba2);">
        <div class="card-body">
          <i class="bi bi-cart-fill fs-1 mb-2"></i>
          <h5>My Orders</h5>
          <p class="fs-4 fw-bold mb-0"><?php echo $myOrders ?? 0; ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center text-white" style="background: linear-gradient(135deg,#f7971e,#ffd200);">
        <div class="card-body">
          <i class="bi bi-bag-fill fs-1 mb-2"></i>
          <h5>Available Items</h5>
          <p class="fs-4 fw-bold mb-0"><?php echo $availableItems ?? 0; ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center text-white" style="background: linear-gradient(135deg,#56ab2f,#a8e063);">
        <div class="card-body">
          <i class="bi bi-star-fill fs-1 mb-2"></i>
          <h5>Wishlist</h5>
          <p class="fs-4 fw-bold mb-0"><?php echo $wishlistCount ?? 0; ?></p>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card text-center text-white" style="background: linear-gradient(135deg,#ff416c,#ff4b2b);">
        <div class="card-body">
          <i class="bi bi-credit-card-fill fs-1 mb-2"></i>
          <h5>Transactions</h5>
          <p class="fs-4 fw-bold mb-0"><?php echo $totalTransactions ?? 0; ?></p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once '../footer.php'; ?>
