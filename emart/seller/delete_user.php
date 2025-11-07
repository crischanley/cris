<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($user_id <= 0) {
    header("Location: users.php");
    exit;
}

if ($user_id == $_SESSION['user_id']) {
    $_SESSION['error_message'] = "You cannot delete your own account!";
    header("Location: users.php");
    exit;
}

$check_stmt = $con->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
$check_stmt->bind_param("i", $user_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    header("Location: users.php");
    exit;
}

$user = $check_result->fetch_assoc();
$check_stmt->close();

if (isset($_POST['confirm_delete'])) {
    $delete_stmt = $con->prepare("DELETE FROM users WHERE id = ?");
    $delete_stmt->bind_param("i", $user_id);

    if ($delete_stmt->execute()) {
        $_SESSION['success_message'] = "User deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Failed to delete user. Please try again.";
    }

    $delete_stmt->close();
    header("Location: users.php");
    exit;
}

include '../header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3">
            <?php include 'sidebar.php'; ?>
        </div>

        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Delete User</h2>
                <a href="users.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Users
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="alert alert-danger">
                        <h4><i class="fas fa-exclamation-triangle me-2"></i>Warning!</h4>
                        <p>You are about to delete the following user:</p>
                        <ul>
                            <li><strong>Name:</strong> <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></li>
                            <li><strong>User ID:</strong> #<?php echo $user_id; ?></li>
                        </ul>
                        <p class="mb-0"><strong>This action cannot be undone!</strong> All user data, including orders and reviews, will be permanently deleted.</p>
                    </div>

                    <form method="post">
                        <div class="d-flex gap-2">
                            <button type="submit" name="confirm_delete" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i>Confirm Delete
                            </button>
                            <a href="users.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
