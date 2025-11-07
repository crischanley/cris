<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$pageTitle = "Manage Users";
include '../header.php';
?>

<style>
/* Sidebar and main content styles */
#sidebar {
    width: 250px;
    background-color: var(--sidebar-bg);
    color: var(--text-color);
    border-right: 1px solid var(--border-color);
    min-height: 100vh;
    position: fixed;
    top: 56px;
    left: 0;
    padding-top: 20px;
    transition: transform 0.3s ease;
}
#sidebar.hidden { transform: translateX(-100%); }
#sidebar a { display: block; padding: 10px 15px; color: var(--text-color); text-decoration: none; border-radius: 8px; transition: background 0.2s; }
#sidebar a:hover { background: rgba(0,0,0,0.05); }
#main-content { margin-left: 250px; padding: 30px; transition: margin-left 0.3s ease; }
#main-content.full { margin-left: 0; }
@media (max-width: 768px) {
    #sidebar { transform: translateX(-100%); }
    #main-content { margin-left: 0; padding: 15px; }
}
</style>

<!-- Sidebar -->
<nav id="sidebar">
    <h4 class="text-center fw-bold mb-4 border-bottom pb-2">Seller Panel</h4>
    <ul class="nav flex-column px-2">
        <li class="nav-item mb-2"><a href="index.php"><i class="bi bi-house-door me-2"></i> Dashboard</a></li>
        <li class="nav-item mb-2"><a href="products.php"><i class="bi bi-box-seam me-2"></i> Products</a></li>
        <li class="nav-item mb-2"><a href="orders.php"><i class="bi bi-cart4 me-2"></i> Orders</a></li>
        <li class="nav-item mb-2"><a href="users.php" class="fw-bold"><i class="bi bi-people me-2"></i> Users</a></li>
        <li class="nav-item mb-2"><a href="reports.php"><i class="bi bi-bar-chart-line me-2"></i> Reports</a></li>
        <li class="nav-item mt-3">
            <a href="../logout.php" class="btn btn-danger w-100"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
        </li>
    </ul>
</nav>

<!-- Main content -->
<div id="main-content">
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0"><i class="fas fa-users me-2"></i> Manage Users</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Type</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $stmt = $con->prepare("SELECT id, first_name, last_name, email, user_type FROM users ORDER BY id ASC");
                                    $stmt->execute();
                                    $result = $stmt->get_result();

                                    if ($result->num_rows > 0) {
                                        while ($user = $result->fetch_assoc()) {
                                            echo '<tr>';
                                            echo '<td>' . htmlspecialchars($user['id']) . '</td>';
                                            echo '<td>' . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) . '</td>';
                                            echo '<td>' . htmlspecialchars($user['email']) . '</td>';
                                            echo '<td>' . htmlspecialchars(ucfirst($user['user_type'])) . '</td>';
                                            echo '<td>';
                                            echo '<a href="edit_user.php?id=' . $user['id'] . '" class="btn btn-sm btn-info me-2">Edit</a>';
                                            echo '<a href="delete_user.php?id=' . $user['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure you want to delete this user?\');">Delete</a>';
                                            echo '</td>';
                                            echo '</tr>';
                                        }
                                    } else {
                                        echo '<tr><td colspan="5" class="text-center">No users found.</td></tr>';
                                    }
                                    $stmt->close();
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="text-center mt-4">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const sidebar = document.getElementById('sidebar');
const mainContent = document.getElementById('main-content');
document.getElementById('toggleSidebar')?.addEventListener('click', () => {
    sidebar.classList.toggle('hidden');
    mainContent.classList.toggle('full');
});
</script>

<?php include '../footer.php'; ?>
