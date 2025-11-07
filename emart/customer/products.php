<?php
session_start();
include '../connect.php';

$pageTitle = "All Products - E-Mart";
include '../header.php';

// Handle search and category filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

// Prepare query dynamically
$query = "SELECT * FROM products WHERE 1";
$params = [];
$types = "";

if ($search !== '') {
    $query .= " AND name LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

if ($category !== '') {
    $query .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

$stmt = $con->prepare($query);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get distinct categories for filter dropdown
$catResult = $con->query("SELECT DISTINCT category FROM products");
$categories = $catResult->fetch_all(MYSQLI_ASSOC);
?>

<div class="container mt-5">
    <h2 class="mb-4 text-primary">Our Products</h2>

    <!-- Search & Filter Form -->
    <form class="row g-3 mb-4" method="get" action="">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?= htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat['category']); ?>" <?= $cat['category'] === $category ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($cat['category']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Search</button>
        </div>
    </form>

    <!-- Product Grid -->
    <div class="row g-4">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-4">
                    <div class="card shadow border-0 h-100">
                        <?php if (!empty($product['image_path']) && file_exists("../" . $product['image_path'])): ?>
                            <img src="../<?= htmlspecialchars($product['image_path']); ?>" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($product['name']); ?>" 
                                 style="height:250px; object-fit:cover;">
                        <?php else: ?>
                            <img src="../assets/no-image.png" 
                                 class="card-img-top" 
                                 alt="No Image" 
                                 style="height:250px; object-fit:cover;">
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']); ?></h5>
                            <p class="text-success fw-bold mb-3">₱<?= number_format($product['price'], 2); ?></p>
                            <div class="mt-auto d-flex flex-wrap gap-2">
                                <button class="btn btn-success px-3 addToCartBtn" data-id="<?= $product['id']; ?>">
                                    <i class="bi bi-cart-plus me-1"></i> Add to Cart
                                </button>
                                <a href="product.php?id=<?= $product['id']; ?>" class="btn btn-primary px-3">
                                    <i class="bi bi-eye me-1"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No products found.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Toast container -->
<div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 1100;"></div>

<script>
// Add to cart functionality
document.querySelectorAll('.addToCartBtn').forEach(btn => {
    btn.addEventListener('click', function() {
        const prodId = this.dataset.id;
        const formData = new URLSearchParams();
        formData.append('prod_id', prodId);
        formData.append('quantity', 1);

        fetch('add_to_cart.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('✅ Product added to your cart!', 'success');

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
});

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
    setTimeout(() => { toast.remove(); }, 3000);
}
</script>

<?php include '../footer.php'; ?>
