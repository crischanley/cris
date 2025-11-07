<?php
session_start();
include 'connect.php';
include 'logout.php';
header('Location: customer/home.php'); 



$msg = '';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $msg = "Please enter both email and password!";
    } else {
        $stmt = $con->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['fullname'] = $user['fullname'] ?? 'Customer';

            if ($user['user_type'] === 'admin') {
                header('Location: admin/index.php');
            } else {
                header('Location: customer/home.php');
            }
            exit;
        } else {
            $msg = "Invalid email or password!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>E-Mart Login</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
    * {
        font-family: 'Poppins', sans-serif;
    }

    body {
        background: linear-gradient(135deg, #007bff, #6610f2);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-card {
        background: #fff;
        border-radius: 20px;
        width: 100%;
        max-width: 400px;
        padding: 40px 30px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }

    .login-card:hover {
        transform: translateY(-5px);
    }

    .btn-gradient {
        background: linear-gradient(90deg, #007bff, #6610f2);
        border: none;
        color: white;
        transition: 0.3s;
    }

    .btn-gradient:hover {
        opacity: 0.9;
    }

    .text-gradient {
        background: linear-gradient(90deg, #007bff, #6610f2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .alert {
        border-radius: 10px;
    }

    .login-logo {
        animation: fadeIn 1s ease-in;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: scale(0.95);}
        to {opacity: 1; transform: scale(1);}
    }
</style>
</head>

<body>

<div class="login-container d-flex align-items-center justify-content-center">
    <div class="login-card">
        <div class="text-center mb-4 login-logo">
            <i class="fa-solid fa-store fa-3x text-gradient mb-3"></i>
            <h3 class="fw-bold">E-Mart Portal</h3>
            <p class="text-muted">Login to continue shopping</p>
        </div>

        <?php if ($msg): ?>
            <div class="alert alert-danger text-center py-2"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
            <div class="mb-3">
                <input type="email" name="email" class="form-control form-control-lg" placeholder="Email Address" required
                    value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email'], ENT_QUOTES) : '' ?>">
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
            </div>
            <button type="submit" name="login" class="btn btn-gradient w-100 py-2">
                <i class="fa-solid fa-sign-in-alt me-2"></i> Login
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="mb-0">Don’t have an account?
                <a href="register.php" class="fw-semibold text-decoration-none text-gradient">Register</a>
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
