<?php
session_start();
include '../connect.php';
include '../header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header('Location: ../index.php');
    exit;
}

$pageTitle = "Shop - E-Mart";

// Fetch all products
$query = "SELECT id, name, description, price, image_path FROM products ORDER BY id DESC";
$result = $con->query($query);
?>

<div class="container mt-5 pt-4">
  <h2 class="mb-4 text-center text-success"><i class="bi bi-bag-check me-2"></i>Available Products</h2>
  <div class="row g-4">
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden hover-scale">
            
        <?php
          $imgPath = !empty($row['image_path']) ? '../' . $row['image_path'] : '';
        ?>
        <?php if (!empty($imgPath) && file_exists($imgPath)): ?>
          <img src="<?= htmlspecialchars($imgPath); ?>" 
               class="card-img-fit-center" 
               alt="<?= htmlspecialchars($row['name']); ?>" 
               style="height: 200px; object-fit: cover;">
        <?php else: ?>
          <img src="../images/no-image.jpg"
               class="card-img-fit-center" 
               alt="No Image" 
               style="height: 200px; object-fit: cover;">
        <?php endif; ?>

            <div class="card-body d-flex flex-column">
              <h5 class="card-title text-primary"><?= htmlspecialchars($row['name']); ?></h5>
              <p class="card-text small text-muted flex-grow-1">
                <?= nl2br(htmlspecialchars(substr($row['description'], 0, 100))); ?>...
              </p>
              <h6 class="text-success fw-bold mb-3">
                ₱<?= number_format($row['price'], 2); ?>
              </h6>
              <a href="view_product.php?id=<?= (int)$row['id']; ?>" 
                 class="btn btn-outline-primary w-100">
                <i class="bi bi-eye me-1"></i> View Details
              </a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-12 text-center">
        <div class="alert alert-info">
          <i class="bi bi-info-circle me-2"></i>No products available at the moment.
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Optional CSS for hover effect -->
<style>
.hover-scale {
  transition: transform 0.3s, box-shadow 0.3s;
}
.hover-scale:hover {
  transform: translateY(-5px) scale(1.02);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
</style>

<?php include '../footer.php'; ?>
