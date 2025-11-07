<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header("Location: ../index.php");
    exit;
}

if (isset($_POST['submit_review'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id']);
    $rating = intval($_POST['rating']);
    $comment = trim($_POST['comment']);

    if ($rating < 1 || $rating > 5) {
        $error = "Rating must be between 1 and 5 stars.";
    } else {
        $check_stmt = $con->prepare("SELECT id FROM reviews WHERE user_id = ? AND product_id = ?");
        $check_stmt->bind_param("ii", $user_id, $product_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $error = "You have already reviewed this product.";
        } else {
            $stmt = $con->prepare("INSERT INTO reviews (user_id, product_id, rating, comment) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiis", $user_id, $product_id, $rating, $comment);

            if ($stmt->execute()) {
                $success = "Review submitted successfully!";
            } else {
                $error = "Failed to submit review. Please try again.";
            }
            $stmt->close();
        }
        $check_stmt->close();
    }
}

$product = null;
if (isset($_GET['product_id']) && is_numeric($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);
    $product_stmt = $con->prepare("SELECT id, name FROM products WHERE id = ?");
    $product_stmt->bind_param("i", $product_id);
    $product_stmt->execute();
    $product_result = $product_stmt->get_result();
    $product = $product_result->fetch_assoc();
    $product_stmt->close();
}

include '../header.php';
?>

<div class="container mt-4">
    <h2>Add Product Review</h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if ($product): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h5>Reviewing: <?php echo htmlspecialchars($product['name']); ?></h5>
            </div>
        </div>
    <?php endif; ?>

    <form method="post" action="add_review.php">
        <?php if (isset($product)): ?>
            <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
        <?php else: ?>
            <div class="mb-3">
                <label class="form-label">Select Product</label>
                <select name="product_id" class="form-select" required>
                    <option value="">Choose a product...</option>
                    <?php
                    $products_result = $con->query("SELECT id, name FROM products ORDER BY name");
                    if ($products_result) {
                        while ($prod = $products_result->fetch_assoc()):
                    ?>
                            <option value="<?php echo (int)$prod['id']; ?>">
                                <?php echo htmlspecialchars($prod['name']); ?>
                            </option>
                    <?php
                        endwhile;
                    }
                    ?>
                </select>
            </div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Rating</label>
            <select name="rating" class="form-select" required>
                <option value="">Select rating...</option>
                <option value="5">★★★★★ - Excellent</option>
                <option value="4">★★★★ - Very Good</option>
                <option value="3">★★★ - Good</option>
                <option value="2">★★ - Fair</option>
                <option value="1">★ - Poor</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Comment</label>
            <textarea name="comment" class="form-control" placeholder="Share your experience..." rows="5"></textarea>
        </div>

        <button type="submit" name="submit_review" class="btn btn-success">Submit Review</button>
    </form>

    <div class="mt-3">
        <a href="/EMart/customer/home.php">← Back to Dashboard</a>
    </div>
</div>

<?php include '../footer.php'; ?>
