<?php
require_once('security_check.php'); // Verifies they are logged in
require_once('db.php');
$message = "";

if (isset($_POST['update_password'])) {
    $current = $_POST['current_pass'];
    $new = $_POST['new_pass'];
    $confirm = $_POST['confirm_pass'];

    $uid = $_SESSION['user_id'];
    $user_data = $conn->query("SELECT password FROM users WHERE user_id=$uid")->fetch_assoc();

    if (password_verify($current, $user_data['password'])) {
        if ($new === $confirm) {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET password='$hashed' WHERE user_id=$uid");
            $message = "<div class='alert alert-success'>Password updated successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>New passwords do not match.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Current password is incorrect.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile | GPMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card mx-auto shadow" style="max-width: 450px;">
            <div class="card-header bg-primary text-white">Change Password</div>
            <div class="card-body">
                <?php echo $message; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label>Current Password (e.g. TUM2026)</label>
                        <input type="password" name="current_pass" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>New Password</label>
                        <input type="password" name="new_pass" class="form-control" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_pass" class="form-control" required>
                    </div>
                    <button type="submit" name="update_password" class="btn btn-success w-100">Update Password</button>
                    <a href="dashboard.php" class="btn btn-link w-100 mt-2">Back to Dashboard</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>