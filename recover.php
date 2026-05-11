<?php
require_once('db.php');
session_start();
$message = "";

// STAGE 1: IDENTIFY USER ROLE BY EMAIL
if (isset($_POST['check_email'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    
    if ($res->num_rows > 0) {
        $user_data = $res->fetch_assoc();
        
        if ($user_data['role'] == 'admin') {
            // Path for ADMIN: Show security question
            $_SESSION['recover_admin_data'] = $user_data;
        } else {
            // Path for STAFF/SECURITY: Log a request for the Admin
            $conn->query("INSERT INTO reset_requests (user_email, status) VALUES ('$email', 'Pending')");
            $message = "<div class='alert alert-info'><b>Access Restricted:</b> Your request has been sent to the System Administrator. Please contact the office for your temporary password.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>No account found with that email address.</div>";
    }
}

// STAGE 2: ADMIN VERIFICATION (SECRET ANSWER)
if (isset($_POST['verify_answer'])) {
    $admin_data = $_SESSION['recover_admin_data'];
    $submitted_answer = strtolower(trim($_POST['answer']));
    
    if (password_verify($submitted_answer, $admin_data['security_answer'])) {
        $_SESSION['allow_admin_reset'] = true;
    } else {
        $message = "<div class='alert alert-danger'>Incorrect answer. Identity verification failed.</div>";
    }
}

// STAGE 3: ADMIN FINAL RESET
if (isset($_POST['reset_now'])) {
    $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $admin_id = $_SESSION['recover_admin_data']['user_id'];
    
    if ($conn->query("UPDATE users SET password='$new_pass' WHERE user_id=$admin_id")) {
        session_destroy();
        header("Location: index.php?msg=Admin Password Updated");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Recovery | GPMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
<div class="container">
    <div class="card mx-auto shadow border-0" style="max-width: 450px; border-radius: 15px;">
        <div class="card-body p-4">
            <h4 class="text-center fw-bold mb-4">GPMS Recovery Portal</h4>
            <?php echo $message; ?>

            <?php if (!isset($_SESSION['recover_admin_data']) && empty($message)): ?>
                <form method="POST">
                    <p class="small text-muted mb-3 text-center">Enter your email to verify your recovery path.</p>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="staff@tum.ac.ke" required>
                    </div>
                    <button name="check_email" class="btn btn-primary w-100">Verify Account</button>
                </form>

            <?php elseif (isset($_SESSION['recover_admin_data']) && !isset($_SESSION['allow_admin_reset'])): ?>
                <form method="POST">
                    <div class="alert alert-warning small py-2">Administrator Identity Check Required</div>
                    <p class="mb-1 small fw-bold">Question:</p>
                    <p class="mb-3 p-2 bg-light border rounded"><?php echo $_SESSION['recover_admin_data']['security_question']; ?></p>
                    <input type="text" name="answer" class="form-control mb-3" placeholder="Enter your secret answer" required>
                    <button name="verify_answer" class="btn btn-success w-100">Verify Identity</button>
                </form>

            <?php elseif (isset($_SESSION['allow_admin_reset'])): ?>
                <form method="POST">
                    <label class="small fw-bold">Create New Admin Password</label>
                    <input type="password" name="new_password" class="form-control mb-3" required minlength="6">
                    <button name="reset_now" class="btn btn-danger w-100">Update Password</button>
                </form>
            <?php endif; ?>

            <div class="text-center mt-4">
                <a href="index.php" class="text-decoration-none small text-muted">Return to Login</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>