<?php
session_start();
require_once('db.php');
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

if (isset($_GET['id']) && isset($_GET['type'])) {
    $id = $_GET['id'];
    $type = $_GET['type'];
    $current_time = date('Y-m-d H:i:s');

    if ($type == 'individual') {
        $sql = "UPDATE individual_passes SET status='Exited', time_out='$current_time' WHERE pass_id=$id";
    } elseif ($type == 'vehicle') {
        $sql = "UPDATE vehicle_passes SET status='Exited', time_out='$current_time' WHERE vehicle_id=$id";
    }

    if ($conn->query($sql)) {
        header("Location: view_passes.php?msg=Checkout Successful");
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>