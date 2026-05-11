<?php
session_start();
require_once('db.php');
$error = "";
$success = "";

// Handle Reset Request
if (isset($_POST['request_reset'])) {
    $email = $conn->real_escape_string($_POST['req_email']);
    // Check if email exists first
    $user_check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($user_check->num_rows > 0) {
        $conn->query("INSERT INTO reset_requests (user_email, status) VALUES ('$email', 'Pending')");
        $success = "Request sent! Please contact the Admin for your temporary password.";
    } else {
        $error = "Email not found in our system.";
    }
}

// Handle Login
if (isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid password. Forgot it? Request a reset below.";
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | GPMS TUM</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #004a99; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', sans-serif; }
        .login-card { width: 100%; max-width: 400px; border-radius: 15px; border: none; }
    </style>
</head>
<body>

<div class="card login-card shadow-lg p-4">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-primary">GPMS LOGIN</h3>
        <p class="text-muted small">Gate Pass Management System</p>
    </div>

    <?php if($error): ?> <div class="alert alert-danger py-2 small"><?php echo $error; ?></div> <?php endif; ?>
    <?php if($success): ?> <div class="alert alert-success py-2 small"><?php echo $success; ?></div> <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">Email Address</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary w-100 py-2">Login</button>
    </form>

    <div class="text-center mt-4 border-top pt-3">
        <a href="#" data-bs-toggle="modal" data-bs-target="#resetModal" class="text-decoration-none small text-danger me-3">Forgot Password?</a>
        <a href="registration.php" class="text-decoration-none small text-muted">Create Account</a>
    </div>
</div>

<div class="modal fade" id="resetModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Request Password Reset</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted">Enter your registered email. The Admin will reset your password to <b>TUM2026</b>.</p>
                    <input type="email" name="req_email" class="form-control" placeholder="yourname@tum.ac.ke" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="request_reset" class="btn btn-primary">Send Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>