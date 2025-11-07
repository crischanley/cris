<?php
session_start();
include '../connect.php';

// Redirect if user not logged in or not customer
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header('Location: ../index.php');
    exit;
}

// Validate product ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$product_id = intval($_GET['id']);

// Fetch product from database
$stmt = $con->prepare("SELECT id, name, description, price, image_path FROM products WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    include '../header.php';
    echo '<div class="container mt-5"><div class="alert alert-danger text-center">Product not found.</div></div>';
    include '../footer.php';
    exit;
}

$product = $result->fetch_assoc();
$stmt->close();

$pageTitle = htmlspecialchars($product['name']) . " - E-Mart";
include '../header.php';
?>

<div class="container mt-5">
    <div class="card shadow border-0">
        <div class="row g-0">
            <div class="col-md-5">
                <?php if (!empty($product['image_path']) && file_exists("../" . $product['image_path'])): ?>
                    <img src="../<?= htmlspecialchars($product['image_path']); ?>" 
                         class="img-fluid rounded-start" 
                         alt="<?= htmlspecialchars($product['name']); ?>" 
                         style="height:100%; width:100%; object-fit:cover;">
                <?php else: ?>
                    <img src="../assets/no-image.png" 
                         class="img-fluid rounded-start" 
                         alt="No Image" 
                         style="height:100%; width:100%; object-fit:cover;">
                <?php endif; ?>
            </div>

            <div class="col-md-7">
                <div class="card-body p-4">
                    <h3 class="card-title text-primary mb-3"><?= htmlspecialchars($product['name']); ?></h3>
                    <h4 class="text-success fw-bold mb-3">₱<?= number_format($product['price'], 2); ?></h4>
                    <p class="card-text text-muted mb-4"><?= nl2br(htmlspecialchars($product['description'])); ?></p>

                    <div class="d-flex flex-wrap gap-2">
                        <!-- Add to Cart AJAX -->
                        <button id="addToCartBtn" class="btn btn-success px-4">
                            <i class="bi bi-cart-plus me-2"></i>Add to Cart
                        </button>

                        <a href="cart.php" class="btn btn-primary px-4">
                            <i class="bi bi-bag-check me-2"></i>View Cart
                        </a>

                        <a href="products.php" class="btn btn-secondary px-4">
                            <i class="bi bi-arrow-left me-2"></i>Back to Products
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast container -->
<div id="toastContainer" class="position-fixed top-0 end-0 p-3"></div>

<script>
// Add to Cart AJAX
document.getElementById('addToCartBtn').addEventListener('click', function() {
    fetch('add_to_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'prod_id=<?= $product['id'] ?>&quantity=1&addcart=1'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('✅ Product added to your cart!', 'success');
            
            // Update cart badge if exists
            const badge = document.getElementById('cartBadge');
            if (badge) {
                badge.textContent = data.cart_count;
                badge.style.display = data.cart_count > 0 ? 'flex' : 'none';
            }
        } else {
            showToast('⚠️ ' + data.message, 'danger');
        }
    })
    .catch(err => showToast('⚠️ Error adding product', 'danger'));
});

// Toast function
function showToast(message, type='success') {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-bg-${type} border-0 show mb-2`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>`;
    container.appendChild(toast);

    // Auto remove after 3 seconds
    setTimeout(() => { toast.remove(); }, 3000);
}
</script>

<?php include '../footer.php'; ?>
