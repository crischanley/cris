<?php
session_start();
include 'connect.php';

// Check if user isged in
$isLoggedIn = isset($_SESSION['user_id']);
$userType = $isLoggedIn ? ($_SESSION['user_type'] ?? 'customer') : 'guest';
$userName = $isLoggedIn ? ($_SESSION['first_name'] ?? 'User') : 'Guest';

// Fetch featured products (without status column check)
$featured_products = [];
$featured_query = $con->prepare("SELECT * FROM products LIMIT 8");
if ($featured_query) {
    $featured_query->execute();
    $featured_result = $featured_query->get_result();
    while ($row = $featured_result->fetch_assoc()) {
        $featured_products[] = $row;
    }
    $featured_query->close();
}

// Fetch categories (without status column check)
$categories = [];
$cat_query = $con->prepare("SELECT * FROM categories LIMIT 6");
if ($cat_query) {
    $cat_query->execute();
    $cat_result = $cat_query->get_result();
    while ($row = $cat_result->fetch_assoc()) {
        $categories[] = $row;
    }
    $cat_query->close();
}

// Set page title
$pageTitle = "E-Mart - Online Shopping";
include 'header.php';
?>

<!-- Hero Section -->
<section class="hero-section bg-gradient-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3">Welcome to E-Mart</h1>
                <p class="lead mb-4">Discover amazing products at unbeatable prices. Shop from thousands of items with fast delivery and excellent customer service.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="products.php" class="btn btn-light btn-lg px-4 py-2">
                        <i class="bi bi-bag me-2"></i>Shop Now
                    </a>
                    <?php if (!$isLoggedIn): ?>
                        <a href="register.php" class="btn btn-outline-light btn-lg px-4 py-2">
                            <i class="bi bi-person-plus me-2"></i>Join Now
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="bg-light rounded-3 p-4" style="height: 300px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-shop fs-1 text-primary"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="feature-card p-4">
                    <div class="feature-icon bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-truck text-white fs-2"></i>
                    </div>
                    <h4>Free Shipping</h4>
                    <p class="text-muted">Free delivery on orders over ₱500</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="feature-card p-4">
                    <div class="feature-icon bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-shield-check text-white fs-2"></i>
                    </div>
                    <h4>Secure Payment</h4>
                    <p class="text-muted">100% secure payment processing</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="feature-card p-4">
                    <div class="feature-icon bg-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-arrow-clockwise text-white fs-2"></i>
                    </div>
                    <h4>Easy Returns</h4>
                    <p class="text-muted">30-day return policy</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="text-center mb-3">Shop by Category</h2>
                <p class="text-center text-muted">Explore our wide range of product categories</p>
            </div>
        </div>
        <div class="row g-4">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <div class="col-md-4 col-lg-2">
                        <a href="products.php?category=<?= $category['id'] ?>" class="text-decoration-none">
                            <div class="category-card text-center p-4 border rounded-3 hover-shadow">
                                <div class="category-icon mb-3">
                                    <i class="bi bi-<?= $category['icon'] ?? 'tag' ?> fs-1 text-primary"></i>
                                </div>
                                <h6 class="mb-0 text-dark"><?= htmlspecialchars($category['name']) ?></h6>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default categories if none in database -->
                <div class="col-md-4 col-lg-2">
                    <a href="products.php" class="text-decoration-none">
                        <div class="category-card text-center p-4 border rounded-3 hover-shadow">
                            <div class="category-icon mb-3">
                                <i class="bi bi-phone fs-1 text-primary"></i>
                            </div>
                            <h6 class="mb-0 text-dark">Electronics</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 col-lg-2">
                    <a href="products.php" class="text-decoration-none">
                        <div class="category-card text-center p-4 border rounded-3 hover-shadow">
                            <div class="category-icon mb-3">
                                <i class="bi bi-bag fs-1 text-primary"></i>
                            </div>
                            <h6 class="mb-0 text-dark">Fashion</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 col-lg-2">
                    <a href="products.php" class="text-decoration-none">
                        <div class="category-card text-center p-4 border rounded-3 hover-shadow">
                            <div class="category-icon mb-3">
                                <i class="bi bi-house-door fs-1 text-primary"></i>
                            </div>
                            <h6 class="mb-0 text-dark">Home</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 col-lg-2">
                    <a href="products.php" class="text-decoration-none">
                        <div class="category-card text-center p-4 border rounded-3 hover-shadow">
                            <div class="category-icon mb-3">
                                <i class="bi bi-basket fs-1 text-primary"></i>
                            </div>
                            <h6 class="mb-0 text-dark">Groceries</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 col-lg-2">
                    <a href="products.php" class="text-decoration-none">
                        <div class="category-card text-center p-4 border rounded-3 hover-shadow">
                            <div class="category-icon mb-3">
                                <i class="bi bi-dribbble fs-1 text-primary"></i>
                            </div>
                            <h6 class="mb-0 text-dark">Sports</h6>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 col-lg-2">
                    <a href="products.php" class="text-decoration-none">
                        <div class="category-card text-center p-4 border rounded-3 hover-shadow">
                            <div class="category-icon mb-3">
                                <i class="bi bi-book fs-1 text-primary"></i>
                            </div>
                            <h6 class="mb-0 text-dark">Books</h6>
                        </div>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="text-center mb-3">Featured Products</h2>
                <p class="text-center text-muted">Handpicked items just for you</p>
            </div>
        </div>
        <div class="row g-4">
            <?php if (!empty($featured_products)): ?>
                <?php foreach ($featured_products as $product): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="card product-card h-100 border-0 shadow-sm">
                            <div class="position-relative">
                                <div class="product-image-placeholder bg-secondary d-flex align-items-center justify-content-center" 
                                     style="height: 200px; background: #f8f9fa;">
                                    <i class="bi bi-image text-muted fs-1"></i>
                                </div>
                                <?php if (isset($product['discount_price']) && $product['discount_price'] < $product['price']): ?>
                                    <span class="badge bg-danger position-absolute top-0 start-0 m-2">Sale</span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title"><?= htmlspecialchars($product['name'] ?? 'Product Name') ?></h6>
                                <p class="card-text text-muted small flex-grow-1">
                                    <?= substr(htmlspecialchars($product['description'] ?? 'No description available'), 0, 60) ?>...
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <?php if (isset($product['discount_price']) && $product['discount_price'] < $product['price']): ?>
                                            <span class="text-danger fw-bold">₱<?= number_format($product['discount_price'], 2) ?></span>
                                            <small class="text-muted text-decoration-line-through ms-1">₱<?= number_format($product['price'], 2) ?></small>
                                        <?php else: ?>
                                            <span class="fw-bold text-dark">₱<?= number_format($product['price'] ?? 0, 2) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($isLoggedIn && $userType === 'customer'): ?>
                                        <button class="btn btn-outline-primary btn-sm add-to-cart" 
                                                data-product-id="<?= $product['id'] ?>"
                                                data-product-name="<?= htmlspecialchars($product['name'] ?? 'Product') ?>">
                                            <i class="bi bi-cart-plus"></i>
                                        </button>
                                    <?php elseif (!$isLoggedIn): ?>
                                        <a href="index.php" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-cart-plus"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Sample products if no products in database -->
                <div class="col-md-6 col-lg-3">
                    <div class="card product-card h-100 border-0 shadow-sm">
                        <div class="position-relative">
                            <div class="product-image-placeholder bg-secondary d-flex align-items-center justify-content-center" 
                                 style="height: 200px; background: #f8f9fa;">
                                <i class="bi bi-image text-muted fs-1"></i>
                            </div>
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2">Sale</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">Smartphone X</h6>
                            <p class="card-text text-muted small flex-grow-1">
                                Latest smartphone with advanced features and great camera quality.
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-danger fw-bold">₱15,999.00</span>
                                    <small class="text-muted text-decoration-line-through ms-1">₱18,999.00</small>
                                </div>
                                <?php if ($isLoggedIn && $userType === 'customer'): ?>
                                    <button class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                <?php elseif (!$isLoggedIn): ?>
                                    <a href="index.php" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-cart-plus"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card product-card h-100 border-0 shadow-sm">
                        <div class="position-relative">
                            <div class="product-image-placeholder bg-secondary d-flex align-items-center justify-content-center" 
                                 style="height: 200px; background: #f8f9fa;">
                                <i class="bi bi-image text-muted fs-1"></i>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">Wireless Headphones</h6>
                            <p class="card-text text-muted small flex-grow-1">
                                High-quality wireless headphones with noise cancellation.
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-bold text-dark">₱2,499.00</span>
                                </div>
                                <?php if ($isLoggedIn && $userType === 'customer'): ?>
                                    <button class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                <?php elseif (!$isLoggedIn): ?>
                                    <a href="index.php" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-cart-plus"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card product-card h-100 border-0 shadow-sm">
                        <div class="position-relative">
                            <div class="product-image-placeholder bg-secondary d-flex align-items-center justify-content-center" 
                                 style="height: 200px; background: #f8f9fa;">
                                <i class="bi bi-image text-muted fs-1"></i>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">Laptop Backpack</h6>
                            <p class="card-text text-muted small flex-grow-1">
                                Durable laptop backpack with multiple compartments.
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-bold text-dark">₱1,299.00</span>
                                </div>
                                <?php if ($isLoggedIn && $userType === 'customer'): ?>
                                    <button class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                <?php elseif (!$isLoggedIn): ?>
                                    <a href="index.php" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-cart-plus"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card product-card h-100 border-0 shadow-sm">
                        <div class="position-relative">
                            <div class="product-image-placeholder bg-secondary d-flex align-items-center justify-content-center" 
                                 style="height: 200px; background: #f8f9fa;">
                                <i class="bi bi-image text-muted fs-1"></i>
                            </div>
                            <span class="badge bg-danger position-absolute top-0 start-0 m-2">Sale</span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title">Smart Watch</h6>
                            <p class="card-text text-muted small flex-grow-1">
                                Feature-rich smartwatch with health monitoring.
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-danger fw-bold">₱3,999.00</span>
                                    <small class="text-muted text-decoration-line-through ms-1">₱4,999.00</small>
                                </div>
                                <?php if ($isLoggedIn && $userType === 'customer'): ?>
                                    <button class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                <?php elseif (!$isLoggedIn): ?>
                                    <a href="index.php" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-cart-plus"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="products.php" class="btn btn-outline-primary">View All Products</a>
            </div>
        </div>
    </div>
</section>

<!-- Special Offers -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center bg-gradient-primary text-white rounded-3 p-5">
            <div class="col-md-8">
                <h3 class="fw-bold">Special Offer!</h3>
                <p class="mb-3">Get 20% off on your first order. Use code: WELCOME20</p>
                <p class="small">Valid for new customers only. Minimum order: ₱300.</p>
            </div>
            <div class="col-md-4 text-center text-md-end">
                <a href="products.php" class="btn btn-light btn-lg px-4">Shop Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="text-center mb-3">What Our Customers Say</h2>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="testimonial-card bg-white p-4 rounded-3 shadow-sm">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="bi bi-person-fill text-white"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Maria Santos</h6>
                            <div class="text-warning small">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-muted mb-0">"Fast delivery and excellent customer service. My orders always arrive on time and in perfect condition!"</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card bg-white p-4 rounded-3 shadow-sm">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="bi bi-person-fill text-white"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">John Reyes</h6>
                            <div class="text-warning small">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-muted mb-0">"Great prices and quality products. E-Mart is my go-to for online shopping. Highly recommended!"</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card bg-white p-4 rounded-3 shadow-sm">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="bi bi-person-fill text-white"></i>
                        </div>
                        <div>
                            <h6 class="mb-0">Sarah Lim</h6>
                            <div class="text-warning small">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-muted mb-0">"The user interface is so easy to navigate. Found what I needed quickly and checkout was seamless."</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <h3>Stay Updated</h3>
                <p class="text-muted mb-4">Subscribe to our newsletter for the latest products and exclusive offers.</p>
                <form class="d-flex gap-2">
                    <input type="email" class="form-control" placeholder="Enter your email" required>
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
.hero-section {
    background: linear-gradient(135deg, #007bff 0%, #00c6a7 100%);
}

.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.product-card:hover {
    transform: translateY(-5px);
    transition: all 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-3px);
    transition: all 0.3s ease;
}

.category-card:hover {
    background-color: #f8f9fa;
}
</style>

<script>
// Add to cart functionality
document.addEventListener('DOMContentLoaded', function() {
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const productName = this.getAttribute('data-product-name');
            
            // For demo purposes - show success message
            showAlert('success', `${productName} added to cart!`);
            
            // In real implementation, you would make an AJAX call here
            /*
            fetch('add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}&quantity=1`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('success', `${productName} added to cart!`);
                    updateCartBadge();
                } else {
                    showAlert('error', data.message || 'Failed to add item to cart.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('error', 'An error occurred. Please try again.');
            });
            */
        });
    });
    
    function showAlert(type, message) {
        // Create alert element
        const alert = document.createElement('div');
        alert.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
        alert.style.cssText = 'top: 100px; right: 20px; z-index: 1050; min-width: 300px;';
        alert.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(alert);
        
        // Remove alert after 3 seconds
        setTimeout(() => {
            if (alert.parentNode) {
                alert.parentNode.removeChild(alert);
            }
        }, 3000);
    }
});
</script>

<?php
include 'footer.php';
?>