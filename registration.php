<?php
require_once('db.php');
$message = "";

if (isset($_POST['register'])) {
    $user = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $role = $_POST['role'];
    $s_question = $conn->real_escape_string($_POST['security_question']);
    $s_answer = password_hash(strtolower(trim($_POST['security_answer'])), PASSWORD_DEFAULT);
    
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    // --- ADMIN DETERMINANT CHECK ---
    if ($role == 'admin') {
        $admin_key = $_POST['admin_key'];
        if ($admin_key !== "TUM_ADMIN_2026") {
            $message = "<div class='alert alert-danger'>Unauthorized Admin attempt. Registration blocked.</div>";
            $role = null; // Kill the role
        }
    }

    if ($role && $pass === $confirm_pass) {
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, email, password, role, security_question, security_answer) 
                VALUES ('$user', '$email', '$hashed_pass', '$role', '$s_question', '$s_answer')";
        
        if ($conn->query($sql)) {
            $message = "<div class='alert alert-success'>Account Created! <a href='index.php'>Login</a></div>";
        }
    } elseif ($pass !== $confirm_pass) {
        $message = "<div class='alert alert-danger'>Passwords do not match.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Registration | GPMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
        function checkRole() {
            var role = document.getElementById("roleSelect").value;
            var adminKeyDiv = document.getElementById("adminKeyField");
            adminKeyDiv.style.display = (role === "admin") ? "block" : "none";
        }
    </script>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto shadow" style="max-width: 500px;">
        <div class="card-body">
            <h4 class="text-center mb-4">Personnel Entry</h4>
            <?php echo $message; ?>
            <form method="POST">
                <input type="text" name="username" class="form-control mb-3" placeholder="Full Name" required>
                <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                
                <div class="row">
                    <div class="col-6"><input type="password" name="password" class="form-control mb-3" placeholder="Password" required></div>
                    <div class="col-6"><input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirm" required></div>
                </div>

                <select name="role" id="roleSelect" class="form-select mb-3" onchange="checkRole()" required>
                    <option value="staff">Official Staff</option>
                    <option value="security">Security Officer</option>
                    <option value="admin">Administrator</option>
                </select>

                <div id="adminKeyField" style="display:none;" class="mb-3 p-2 border border-danger rounded">
                    <label class="small text-danger fw-bold">Admin Authorization Key</label>
                    <input type="password" name="admin_key" class="form-control" placeholder="Enter Secret Code">
                </div>

                <div class="bg-light p-3 rounded mb-3">
                    <label class="small fw-bold">Security Question (For Recovery)</label>
                    <select name="security_question" class="form-select mb-2">
                        <option>What was your first school?</option>
                        <option>What is your mother's name?</option>
                    </select>
                    <input type="text" name="security_answer" class="form-control" placeholder="Your Answer" required>
                </div>

                <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>