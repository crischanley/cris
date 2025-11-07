<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $con->prepare("SELECT fullname, email FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$first_name = explode(' ', $user['fullname'])[0] ?? 'Customer';

$pageTitle = "E-Mart - Customer Dashboard";
include '../header.php';
?>

<div class="container welcome-container my-5">
    <div class="card text-center user-welcome p-4 shadow">
        <div class="card-body">
            <div class="user-icon mb-3">
                <i class="bi bi-person-circle fs-1 text-primary"></i>
            </div>
            <h1 class="fw-bold mb-3">Welcome, <?php echo htmlspecialchars($first_name); ?>!</h1>
            <p class="lead mb-4">You are logged in as a <strong class="text-primary">Customer</strong></p>
            <p class="text-muted mb-4">Start shopping and manage your orders conveniently.</p>

            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="products.php" class="btn btn-primary btn-lg">
                    <i class="bi bi-grid"></i> Browse Products
                </a>
                <a href="cart.php" class="btn btn-outline-primary btn-lg">
                    <i class="bi bi-cart"></i> View Cart
                </a>
                <a href="orders.php" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-list-check"></i> My Orders
                </a>
                <a href="../logout.php" class="btn btn-outline-danger btn-lg">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
