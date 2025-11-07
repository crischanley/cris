<?php
ob_start();
session_start();

// Use absolute path for database connection
$root = $_SERVER['DOCUMENT_ROOT'] . '/EMart/';
include_once $root . 'connect.php';

// Check if connection is established
if (!isset($con) || $con === null) {
    die("Database connection failed. Please check your connect.php file.");
}

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] === 'admin') {
        header('Location: seller/index.php');
    } else {
        header('Location: home.php');
    }
    exit;
}

$msg = '';

if (isset($_POST['register'])) {
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $first_name = htmlspecialchars(trim($_POST['first_name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $middle_name = htmlspecialchars(trim($_POST['middle_name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $last_name = htmlspecialchars(trim($_POST['last_name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $phone = preg_replace('/[^0-9+\-\s()]/', '', trim($_POST['phone'] ?? ''));
    $type = ($_POST['user_type'] === 'admin') ? 'admin' : 'customer';
    $terms_accepted = isset($_POST['terms']) && $_POST['terms'] === 'on';

    if (empty($first_name) || empty($last_name)) {
        $msg = 'First name and last name are required.';
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = 'Please enter a valid email address.';
    } elseif ($password !== $confirm) {
        $msg = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $msg = 'Password must be at least 6 characters.';
    } elseif (!empty($phone) && !preg_match('/^[0-9+\-\s()]{10,20}$/', $phone)) {
        $msg = 'Please enter a valid phone number (10–20 digits).';
    } elseif (!$terms_accepted) {
        $msg = 'You must accept the Terms and Conditions to register.';
    } else {
        $stmt = $con->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $msg = 'Email already registered. Please use a different email or <a href="index.php" class="alert-link">login here</a>.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $con->prepare('INSERT INTO users (email, password, user_type, first_name, middle_name, last_name, phone, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
                
                if ($ins) {
                    $ins->bind_param('sssssss', $email, $hash, $type, $first_name, $middle_name, $last_name, $phone);
                    if ($ins->execute()) {
                        $_SESSION['registration_success'] = true;
                        header("Location: index.php?success=Registration successful! Please login.");
                        exit;
                    } else {
                        $msg = 'Registration failed. Please try again. Error: ' . $con->error;
                    }
                    $ins->close();
                } else {
                    $msg = 'Database error. Please try again.';
                }
            }
            $stmt->close();
        } else {
            $msg = 'Database connection error. Please try again.';
        }
    }
}

function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// Include header using absolute path
include_once $root . 'header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i>Create Account</h4>
                </div>
                <div class="card-body p-4">
                    <?php if($msg): ?>
                        <div class="alert alert-danger"><?php echo $msg; ?></div>
                    <?php endif; ?>
                    
                    <form method="post" id="registrationForm" novalidate>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="first_name" name="first_name" 
                                    placeholder="First Name" required
                                    value="<?php echo isset($_POST['first_name']) ? esc($_POST['first_name']) : ''; ?>">
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="middle_name" name="middle_name"
                                    placeholder="Middle Name (Optional)"
                                    value="<?php echo isset($_POST['middle_name']) ? esc($_POST['middle_name']) : ''; ?>">
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" id="last_name" name="last_name" 
                                    placeholder="Last Name" required
                                    value="<?php echo isset($_POST['last_name']) ? esc($_POST['last_name']) : ''; ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <input type="email" class="form-control" id="email" name="email" 
                                placeholder="Email Address" required
                                value="<?php echo isset($_POST['email']) ? esc($_POST['email']) : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                placeholder="+63 XXX XXX XXXX"
                                pattern="[0-9+\-\s()]{10,20}"
                                value="<?php echo isset($_POST['phone']) ? esc($_POST['phone']) : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Password (at least 6 characters)" required minlength="6">
                        </div>

                        <div class="mb-3">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                                placeholder="Confirm Password" required>
                        </div>

                        <div class="mb-4">
                            <select class="form-select" id="user_type" name="user_type" required>
                                <option value="customer" <?php echo (!isset($_POST['user_type']) || $_POST['user_type'] == 'customer') ? 'selected' : ''; ?>>Customer</option>
                                <option value="admin" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] == 'admin') ? 'selected' : ''; ?>>Administrator</option>
                            </select>
                            <div class="form-text">Note: Administrator accounts may require verification.</div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a>
                                </label>
                            </div>
                        </div>

                        <button type="submit" name="register" class="btn btn-primary w-100 py-2">
                            <i class="fas fa-user-plus me-2"></i>Create Account
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="mb-0">Already have an account? 
                            <a href="index.php" class="text-decoration-none">Sign in here</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Terms and Conditions Modal -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="termsModalLabel">Terms and Conditions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6>1. Account Registration</h6>
                <p>You must provide accurate and complete information when creating an account. You are responsible for maintaining the confidentiality of your account credentials.</p>
                
                <h6>2. User Responsibilities</h6>
                <p>You agree to use this service in compliance with all applicable laws and regulations. You are solely responsible for all activities that occur under your account.</p>
                
                <h6>3. Privacy</h6>
                <p>Your personal information will be handled in accordance with our Privacy Policy. We are committed to protecting your data and privacy.</p>
                
                <h6>4. Service Usage</h6>
                <p>You agree not to misuse the service or help anyone else do so. This includes not engaging in any illegal activities or violating others' rights.</p>
                
                <h6>5. Account Security</h6>
                <p>You are responsible for safeguarding your password and for any activities or actions under your account. Notify us immediately of any security breach.</p>
                
                <h6>6. Modifications</h6>
                <p>We reserve the right to modify these terms at any time. Continued use of the service after changes constitutes acceptance of the new terms.</p>
                
                <h6>7. Termination</h6>
                <p>We may suspend or terminate your account if you violate these terms or engage in any fraudulent or illegal activities.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('registrationForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password');
    const confirm = document.getElementById('confirm_password');
    const terms = document.getElementById('terms');
    
    if (password.value !== confirm.value) {
        e.preventDefault();
        confirm.setCustomValidity("Passwords don't match");
        confirm.reportValidity();
    } else {
        confirm.setCustomValidity('');
    }
    
    if (!terms.checked) {
        e.preventDefault();
        terms.setCustomValidity("You must accept the Terms and Conditions");
        terms.reportValidity();
    } else {
        terms.setCustomValidity('');
    }
});

document.getElementById('confirm_password').addEventListener('input', function() {
    const password = document.getElementById('password');
    const confirm = document.getElementById('confirm_password');
    
    if (password.value !== confirm.value) {
        confirm.setCustomValidity("Passwords don't match");
    } else {
        confirm.setCustomValidity('');
    }
});

document.getElementById('terms').addEventListener('change', function() {
    if (this.checked) {
        this.setCustomValidity('');
    }
});
</script>

<?php 
// Include footer using absolute path
include_once $root . 'footer.php'; 
ob_end_flush();
?>