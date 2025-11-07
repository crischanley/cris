<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['user_type'] != 'admin') {
    ob_start();
    include '../header.php';
    echo "<div class='alert alert-danger'>Access denied. Admins only.</div>";
    include '../footer.php';
    exit;
}

include '../connect.php';

$market_categories = [
    'Grocery Market' => 'Fruits, vegetables, packaged foods, beverages',
    'Pharmaceutical / Medicine Market' => 'Prescription drugs, over-the-counter meds, supplements',
    'Apparel / Fashion Market' => 'Clothing, footwear, accessories',
    'Electronics Market' => 'Smartphones, TVs, laptops, tablets',
    'Automobile Market' => 'Cars, motorcycles, spare parts, EVs',
    'Beauty & Personal Care Market' => 'Skincare, cosmetics, shampoo, perfumes',
    'Home Appliances Market' => 'Refrigerators, washing machines, microwaves',
    'Furniture Market' => 'Sofas, beds, tables, wardrobes',
    'Real Estate Market' => 'Residential, commercial, rental properties',
    'Education Market' => 'Online courses, schools, tutoring, edtech',
    'Healthcare Services Market' => 'Hospitals, clinics, diagnostics, therapy',
    'Financial Services Market' => 'Banking, insurance, investment services',
    'Food & Beverage Market' => 'Restaurants, packaged snacks, soft drinks',
    'Entertainment Market' => 'Movies, streaming, games, events',
    'Travel & Tourism Market' => 'Flights, hotels, travel packages',
    'Construction Market' => 'Building materials, labor, tools',
    'Technology / IT Market' => 'Software, hardware, cloud services',
    'Pet Care Market' => 'Pet food, grooming, veterinary services',
    'Sports & Fitness Market' => 'Equipment, gyms, sportswear'
];

$id = $name = $description = $price = $stock = $market_category = $image_path = '';
$is_edit = false;

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $con->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $name = $product['name'];
        $description = $product['description'] ?? '';
        $price = $product['price'];
        $stock = $product['stock'] ?? 0;
        $market_category = $product['market_category'] ?? '';
        $image_path = $product['image_path'] ?? '';
        $is_edit = true;
    }
    $stmt->close();
}

if (isset($_POST['name']) && isset($_POST['price'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $market_category = $_POST['market_category'];

    $image_path = $_POST['existing_image'] ?? '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $_FILES['image']['type'];

        if (in_array($file_type, $allowed_types)) {
            $upload_dir = '../uploads/products/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $file_extension;
            $target_path = $upload_dir . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                $image_path = 'uploads/products/' . $filename;

                if (!empty($_POST['existing_image']) && file_exists('../' . $_POST['existing_image'])) {
                    unlink('../' . $_POST['existing_image']);
                }
            }
        }
    }

    if ($is_edit) {
        $stmt = $con->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, market_category=?, image_path=? WHERE id=?");
        $stmt->bind_param("ssdissi", $name, $description, $price, $stock, $market_category, $image_path, $id);
    } else {
        $stmt = $con->prepare("INSERT INTO products (name, description, price, stock, market_category, image_path) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdiss", $name, $description, $price, $stock, $market_category, $image_path);
    }

    if ($stmt->execute()) {
        if ($is_edit) {
            $message = "Product updated successfully!";
            $message_type = "success";
        } else {
            header("Location: products.php");
            exit;
        }
    } else {
        $message = "Error saving product: " . $con->error;
        $message_type = "danger";
    }
    $stmt->close();
}

include '../header.php';
?>

<style>
    /* Sidebar styles */
    #sidebar {
        width: 250px;
        background-color: var(--sidebar-bg);
        color: var(--text-color);
        border-right: 1px solid var(--border-color);
        min-height: 100vh;
        position: fixed;
        top: 56px; /* Adjust if your navbar height differs */
        left: 0;
        padding-top: 20px;
        transition: transform 0.3s ease;
        transform: translateX(0); /* visible by default */
        z-index: 1000;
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
</style>

<!-- Sidebar -->
<nav id="sidebar">
    <h4 class="text-center fw-bold mb-4 border-bottom">Seller Panel</h4>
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
            <h2 class="fw-bold mb-0"><?php echo $is_edit ? 'Edit Product' : 'Add New Product'; ?></h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h4><?php echo $is_edit ? 'Edit Product' : 'Add New Product'; ?></h4>
                </div>
                <div class="card-body">
                    <?php if (isset($message)): ?>
                        <div class="alert alert-<?php echo $message_type; ?>">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <?php if ($is_edit): ?>
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <?php endif; ?>

                        <?php if (!empty($image_path)): ?>
                            <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($image_path); ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="name" class="form-label">Product Name *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                value="<?php echo htmlspecialchars($name); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" 
                                    rows="3"><?php echo htmlspecialchars($description); ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="price" class="form-label">Price (₱) *</label>
                                    <input type="number" class="form-control" id="price" name="price" 
                                        step="0.01" min="0" value="<?php echo $price; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="stock" class="form-label">Stock Quantity *</label>
                                    <input type="number" class="form-control" id="stock" name="stock" 
                                        min="0" value="<?php echo $stock; ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="market_category" class="form-label">Market Category *</label>
                            <select class="form-select" id="market_category" name="market_category" required>
                                <option value="">Select a Market Category</option>
                                <?php foreach ($market_categories as $category => $description): ?>
                                    <option value="<?php echo htmlspecialchars($category); ?>" 
                                        <?php echo $market_category == $category ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Choose the appropriate market category for this product</div>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Product Image</label>
                            <input type="file" class="form-control" id="image" name="image" 
                                accept="image/jpeg,image/png,image/gif,image/webp">
                            <?php if (!empty($image_path)): ?>
                                <div class="mt-2">
                                    <img src="../<?php echo htmlspecialchars($image_path); ?>" 
                                        alt="Current product image" style="max-height: 150px;" class="img-thumbnail">
                                    <div class="form-text">Current image</div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="index.php" class="btn btn-secondary me-md-2">Back</a>
                            <button type="submit" class="btn btn-primary">
                                <?php echo $is_edit ? 'Update Product' : 'Add Product'; ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <h4>All Products</h4>
        <?php
        $products = $con->query("SELECT * FROM products ORDER BY id ASC");
        if ($products && $products->num_rows > 0): ?>
            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($p = $products->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $p['id']; ?></td>
                            <td>
                                <?php if (!empty($p['image_path'])): ?>
                                    <img src="../<?php echo htmlspecialchars($p['image_path']); ?>" 
                                        width="70" height="70" style="object-fit:cover;">
                                <?php else: ?>
                                    <span class="text-muted">No image</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($p['name']); ?></td>
                            <td><?php echo htmlspecialchars($p['market_category']); ?></td>
                            <td>₱<?php echo number_format($p['price'], 2); ?></td>
                            <td><?php echo $p['stock']; ?></td>
                            <td>
                                <a href="products.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                                <a href="product_delete.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info mt-3">No products found.</div>
        <?php endif; ?>
    </div>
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

<?php include '../footer.php'; ?>
