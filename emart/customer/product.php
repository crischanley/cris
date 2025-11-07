<?php
session_start();
include '../connect.php';
include '../header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Invalid product ID.</div></div>";
    include '../footer.php';
    exit;
}

$stmt = $con->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Product not found.</div></div>";
    include '../footer.php';
    exit;
}
?>

<div class="container my-4">
    <div class="mb-3">
        <a href="/EMart/customer/home.php" class="btn btn-secondary">
            ← Back to Dashboard
        </a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <?php if (!empty($product['image']) && file_exists("../uploads/" . $product['image'])): ?>
                <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" class="img-fluid rounded shadow-sm" alt="<?php echo htmlspecialchars($product['name']); ?>">
            <?php else: ?>
                <img src="../assets/no-image.png" class="img-fluid rounded shadow-sm" alt="No Image">
            <?php endif; ?>
        </div>

        <div class="col-md-8">
            <h3 class="fw-bold mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            <h4 class="text-success mb-3">₱<?php echo number_format($product['price'], 2); ?></h4>

            <form method="post" action="add_to_cart.php" class="d-flex align-items-center gap-2 flex-wrap">
                <input type="hidden" name="prod_id" value="<?php echo (int)$product['id']; ?>">
                <div>
                    <input type="number" name="quantity" value="1" min="1" class="form-control" style="width:100px;">
                </div>
                <button type="submit" name="addcart" class="btn btn-success">
                    Add to Cart
                </button>

                <a href="cart.php" class="btn btn-primary">
                    View Cart
                </a>
            </form>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
