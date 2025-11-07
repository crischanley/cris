<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    include '../header.php';
    echo "<div class='alert alert-danger'>Access denied. Admins only.</div>";
    include '../footer.php';
    exit;
}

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

if (isset($_POST['submit'])) {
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

<div class="container mt-4">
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
                                <?php foreach ($market_categories as $category => $desc): ?>
                                    <option value="<?php echo htmlspecialchars($category); ?>" 
                                        <?php echo $market_category == $category ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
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
                            <a href="products.php" class="btn btn-secondary me-md-2">Cancel</a>
                            <button type="submit" name="submit" class="btn btn-primary">
                                <?php echo $is_edit ? 'Update Product' : 'Add Product'; ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
