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

$stmt = $con->prepare("SELECT id, first_name, last_name, email, phone, user_type, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: users.php");
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();

if (isset($_POST['update_user'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $user_type = $_POST['user_type'];

    if (!empty($first_name) && !empty($last_name) && !empty($email)) {

        $check_stmt = $con->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check_stmt->bind_param("si", $email, $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $error = "Email already exists!";
        } else {
            $update_stmt = $con->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, user_type = ? WHERE id = ?");
            $update_stmt->bind_param("sssssi", $first_name, $last_name, $email, $phone, $user_type, $user_id);

            if ($update_stmt->execute()) {
                $_SESSION['success_message'] = "User updated successfully!";
                header("Location: users.php");
                exit;
            } else {
                $error = "Failed to update user. Please try again.";
            }

            $update_stmt->close();
        }
        $check_stmt->close();
    } else {
        $error = "Please fill in all required fields.";
    }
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
                <h2>Edit User</h2>
                <a href="users.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Users
                </a>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <form method="post">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" 
                                    value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" 
                                    value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label for="user_type" class="form-label">User Type *</label>
                            <select class="form-select" id="user_type" name="user_type" required>
                                <option value="customer" <?php echo $user['user_type'] == 'customer' ? 'selected' : ''; ?>>Customer</option>
                                <option value="admin" <?php echo $user['user_type'] == 'admin' ? 'selected' : ''; ?>>Administrator</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <p class="text-muted">
                                <strong>Registered:</strong> <?php echo date('F j, Y g:i A', strtotime($user['created_at'])); ?>
                            </p>
                        </div>

                        <button type="submit" name="update_user" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update User
                        </button>
                        <a href="users.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
