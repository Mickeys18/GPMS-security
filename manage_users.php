<?php
// 1. Security Check - Ensures only Admins can manage personnel
require_once('security_check.php');
restrictToAdmin(); 
require_once('db.php');

$message = "";

// --- FEATURE: ADMIN-LED PASSWORD RESET ---
// Resets a staff/security password to a default "TUM2026"
if (isset($_GET['reset_id'])) {
    $uid = intval($_GET['reset_id']);
    $default_pass = password_hash("TUM2026", PASSWORD_DEFAULT);
    
    // Prevent admin from resetting their own password here (should use recover.php)
    if ($uid == $_SESSION['user_id']) {
        $message = "<div class='alert alert-danger'>Use the recovery page to change your own password.</div>";
    } else {
        $sql = "UPDATE users SET password = '$default_pass' WHERE user_id = $uid";
        if ($conn->query($sql)) {
            $message = "<div class='alert alert-info shadow-sm'>Password reset successfully to: <strong>TUM2026</strong></div>";
        }
    }
}

// --- FEATURE: USER DELETION ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id == $_SESSION['user_id']) {
        $message = "<div class='alert alert-danger'>You cannot delete the active admin account.</div>";
    } else {
        $sql = "DELETE FROM users WHERE user_id = $id";
        if ($conn->query($sql)) {
            $message = "<div class='alert alert-success'>User account removed from system.</div>";
        }
    }
}

// Fetch all users including the new 'staff' role
$users = $conn->query("SELECT * FROM users ORDER BY role ASC, username ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Personnel | GPMS TUM</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .navbar-tum { background-color: #004a99; color: white; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .badge-admin { background-color: #dc3545; }
        .badge-security { background-color: #198754; }
        .badge-staff { background-color: #0dcaf0; color: #000; }
    </style>
</head>
<body>

<nav class="navbar navbar-tum p-3 mb-4 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand mb-0 h1"><i class="fas fa-users-cog me-2"></i> Personnel Administration</span>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm px-4">Dashboard</a>
    </div>
</nav>

<div class="container">
    <?php echo $message; ?>

    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">System Users</h4>
            <a href="registration.php" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Register New</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Security Question Set?</th>
                        <th class="text-center">Account Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($u = $users->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($u['username']); ?></strong></td>
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <td>
                            <?php 
                                $roleClass = "badge-staff";
                                if($u['role'] == 'admin') $roleClass = "badge-admin";
                                if($u['role'] == 'security') $roleClass = "badge-security";
                            ?>
                            <span class="badge <?php echo $roleClass; ?>">
                                <?php echo strtoupper($u['role']); ?>
                            </span>
                        </td>
                        <td>
                            <?php echo (!empty($u['security_question'])) ? '<i class="fas fa-check-circle text-success"></i> Yes' : '<i class="fas fa-times-circle text-muted"></i> No'; ?>
                        </td>
                        <td class="text-center">
                            <?php if($u['user_id'] != $_SESSION['user_id']): ?>
                                <a href="manage_users.php?reset_id=<?php echo $u['user_id']; ?>" 
                                   class="btn btn-sm btn-outline-warning me-1" 
                                   title="Reset to Default Password"
                                   onclick="return confirm('Reset password for <?php echo $u['username']; ?> to TUM2026?');">
                                    <i class="fas fa-key"></i> Reset
                                </a>
                                
                                <a href="manage_users.php?delete=<?php echo $u['user_id']; ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   title="Remove User"
                                   onclick="return confirm('Permanently delete this account?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            <?php else: ?>
                                <span class="badge bg-secondary">Current Session</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-4 p-3 bg-white rounded border text-muted small">
        <strong>Admin Tip:</strong> Resetting a password sets it to <code>TUM2026</code>. Instruct the staff member to log in and update it immediately for security.
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>