<?php
session_start();
include '../connect.php';

// Session check must come before any output (like header.php)
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header('Location: ../index.php');
    exit;
}

include '../header.php'; // include header after session check

$user_id = $_SESSION['user_id'];
$userQuery = $con->query("SELECT first_name, last_name FROM users WHERE id = '$user_id' LIMIT 1");
$user = $userQuery->fetch_assoc();

$pageTitle = "Welcome - E-Mart";
?>

<div class="container mt-5 pt-4 text-center">
  
  <!-- Welcome Section -->
  <div class="card text-center shadow-lg p-4 mb-5 border-0 rounded-4" 
       style="background: linear-gradient(135deg, #007bff, #00c6a7); color: white;">
    <div class="card-body">
      <i class="bi bi-person-circle fa-4x mb-3"></i>
      <h3 class="fw-bold mb-2">Welcome, <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>!</h3>
      <p class="mb-2">You are logged in.</p>
      <p class="text-light mb-0">Start exploring our products and enjoy shopping!</p>
    </div>
  </div>

  <!-- Shop Now Button -->
  <div class="my-5">
    <a href="products.php" class="btn btn-lg btn-success shadow-lg px-5 py-3 rounded-pill">
      <i class="bi bi-cart4 me-2"></i> Shop Now
    </a>
  </div>

</div>

<?php include '../footer.php'; ?>
