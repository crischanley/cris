<?php
session_start();
include '../connect.php';
include '../header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'customer') {
    header('Location: ../index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = '';

if (isset($_POST['update_profile'])) {
    $first_name = htmlspecialchars(trim($_POST['first_name']), ENT_QUOTES);
    $last_name = htmlspecialchars(trim($_POST['last_name']), ENT_QUOTES);
    $phone = htmlspecialchars(trim($_POST['phone']), ENT_QUOTES);
    $address = htmlspecialchars(trim($_POST['address']), ENT_QUOTES);

    $stmt = $con->prepare("UPDATE users SET first_name = ?, last_name = ?, phone = ?, address = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $first_name, $last_name, $phone, $address, $user_id);
    if ($stmt->execute()) {
        $msg = '<div class="alert alert-success">Profile updated successfully!</div>';
        $_SESSION['first_name'] = $first_name;
    } else {
        $msg = '<div class="alert alert-danger">Failed to update profile.</div>';
    }
    $stmt->close();
}

// Fetch current user data
$stmt = $con->prepare("SELECT first_name, last_name, email, phone, address FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>

<div class="container mt-5">
    <h2>My Profile</h2>
    <?= $msg ?>
    <form method="post">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">First Name</label>
                <input type="text" class="form-control" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" class="form-control" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="tel" class="form-control" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Shipping Address</label>
            <textarea class="form-control" name="address" rows="3"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
        </div>
        <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
    </form>
    <a href="home.php" class="btn btn-secondary mt-3">← Back to Dashboard</a>
</div>

<?php include '../footer.php'; ?>