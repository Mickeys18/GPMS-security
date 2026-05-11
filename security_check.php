<?php
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

// Function to check if the user is a logged-in Admin
function restrictToAdmin() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        echo "<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>
                <h2 style='color:red;'>Access Denied</h2>
                <p>You must be an Administrator to access this page.</p>
                <a href='dashboard.php'>Back to Dashboard</a>
              </div>";
        exit;
    }
}

// Function to check if the user is logged in at all
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit;
    }
}
?>