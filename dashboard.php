<?php
require_once('security_check.php');
require_once('db.php');

$admin_id = $_SESSION['user_id'];
$message = "";

// --- QUICK RESET LOGIC (Clears the notification immediately) ---
if (isset($_GET['quick_reset_id']) && $_SESSION['role'] == 'admin') {
    $req_id = intval($_GET['quick_reset_id']);
    $user_email = $conn->real_escape_string($_GET['email']);
    $new_pass = password_hash("TUM2026", PASSWORD_DEFAULT);

    $conn->query("UPDATE users SET password='$new_pass' WHERE email='$user_email'");
    $conn->query("UPDATE reset_requests SET status='Completed', handled_by=$admin_id WHERE request_id=$req_id");
    
    $message = "<div class='alert alert-success alert-dismissible fade show'>
                    <i class='fas fa-check-circle me-2'></i> Success: <b>$user_email</b> reset to <b>TUM2026</b>.
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
}

// Stats for the Dashboard
$v_count = $conn->query("SELECT COUNT(*) as total FROM individual_passes")->fetch_assoc()['total'];
$veh_count = $conn->query("SELECT COUNT(*) as total FROM vehicle_passes")->fetch_assoc()['total'];
$staff_count = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

// Fetch Pending Reset Requests
$pending_reqs = $conn->query("SELECT * FROM reset_requests WHERE status='Pending' ORDER BY request_date DESC");
$req_count = $pending_reqs->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GPMS Dashboard | Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f7f9; font-family: 'Inter', 'Segoe UI', sans-serif; }
        .navbar-custom { background: linear-gradient(135deg, #004a99 0%, #002d5f 100%); }
        
        /* Gradient Stat Cards */
        .stat-card { border: none; border-radius: 15px; transition: transform 0.3s; color: white; }
        .stat-card:hover { transform: translateY(-5px); }
        .bg-gradient-blue { background: linear-gradient(45deg, #4e73df 0%, #224abe 100%); }
        .bg-gradient-green { background: linear-gradient(45deg, #1cc88a 0%, #13855c 100%); }
        .bg-gradient-orange { background: linear-gradient(45deg, #f6c23e 0%, #dda20a 100%); }
        
        /* Admin Activity Style */
        .activity-card { border-radius: 15px; border: none; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1); }
        .request-item { border-left: 5px solid #f6c23e; background: #fffdf5; border-radius: 8px; }
        
        /* Graph Placeholder */
        .chart-container { height: 250px; background: white; border-radius: 15px; padding: 20px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-custom p-3 shadow-sm mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand fw-bold"><i class="fas fa-shield-alt me-2"></i> GPMS - SYSTEM CONTROL</span>
        <div>
            <span class="text-white me-3 small">Logged in as: <b><?php echo $_SESSION['username']; ?></b></span>
            <a href="logout.php" class="btn btn-sm btn-danger rounded-pill px-3">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <?php echo $message; ?>

    <?php if($_SESSION['role'] == 'admin' && $req_count > 0): ?>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 font-weight-bold text-danger"><i class="fas fa-exclamation-circle me-2"></i> Critical: Pending Security Resets</h6>
        </div>
        <div class="card-body">
            <?php while($row = $pending_reqs->fetch_assoc()): ?>
            <div class="request-item d-flex justify-content-between align-items-center p-3 mb-2 shadow-sm">
                <div>
                    <span class="fw-bold d-block"><?php echo $row['user_email']; ?></span>
                    <small class="text-muted">Requested: <?php echo date('M d, H:i A', strtotime($row['request_date'])); ?></small>
                </div>
                <a href="dashboard.php?quick_reset_id=<?php echo $row['request_id']; ?>&email=<?php echo $row['user_email']; ?>" 
                   class="btn btn-danger btn-sm rounded-pill px-4"
                   onclick="return confirm('Authorize reset for this officer?')">
                   Quick Reset
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="row g-4 mb-4 text-center">
        <div class="col-md-4">
            <div class="card stat-card bg-gradient-blue p-4">
                <i class="fas fa-user-check fa-2x mb-2"></i>
                <h2 class="fw-bold"><?php echo $v_count; ?></h2>
                <p class="mb-0">Individual Entries</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-gradient-green p-4">
                <i class="fas fa-car fa-2x mb-2"></i>
                <h2 class="fw-bold"><?php echo $veh_count; ?></h2>
                <p class="mb-0">Vehicle Clearances</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-gradient-orange p-4">
                <i class="fas fa-users-cog fa-2x mb-2"></i>
                <h2 class="fw-bold"><?php echo $staff_count; ?></h2>
                <p class="mb-0">Registered Personnel</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="activity-card card p-4 h-100">
                <h5 class="fw-bold text-muted mb-3"><i class="fas fa-chart-line me-2"></i> Weekly Traffic Overview</h5>
                <div class="chart-container d-flex align-items-end justify-content-between border-bottom">
                    <div class="bg-primary" style="height: 40%; width: 10%; border-radius: 5px 5px 0 0;"></div>
                    <div class="bg-primary" style="height: 65%; width: 10%; border-radius: 5px 5px 0 0;"></div>
                    <div class="bg-primary" style="height: 45%; width: 10%; border-radius: 5px 5px 0 0;"></div>
                    <div class="bg-primary" style="height: 80%; width: 10%; border-radius: 5px 5px 0 0;"></div>
                    <div class="bg-primary" style="height: 30%; width: 10%; border-radius: 5px 5px 0 0;"></div>
                    <div class="bg-success" style="height: 95%; width: 10%; border-radius: 5px 5px 0 0;"></div>
                    <div class="bg-primary" style="height: 50%; width: 10%; border-radius: 5px 5px 0 0;"></div>
                </div>
                <div class="d-flex justify-content-between mt-2 small text-muted">
                    <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="activity-card card p-4">
                <h5 class="fw-bold text-muted mb-4"><i class="fas fa-bolt me-2"></i> Quick Actions</h5>
                <a href="create_pass.php" class="btn btn-outline-primary mb-3 text-start py-3">
                    <i class="fas fa-id-card me-3"></i> Issue Gate Pass
                </a>
                <a href="view_passes.php" class="btn btn-outline-success mb-3 text-start py-3">
                    <i class="fas fa-table me-3"></i> View Access Logs
                </a>
                <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="manage_users.php" class="btn btn-outline-dark mb-3 text-start py-3">
                    <i class="fas fa-user-lock me-3"></i> User Permissions
                </a>
                <?php endif; ?>
                <a href="profile.php" class="btn btn-outline-secondary text-start py-3">
                    <i class="fas fa-cog me-3"></i> My Profile Settings
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>