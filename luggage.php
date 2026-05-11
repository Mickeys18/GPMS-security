<?php
session_start();
require_once('db.php');
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$message = "";
if (isset($_POST['add_luggage'])) {
    $owner = $conn->real_escape_string($_POST['owner_name']);
    $desc = $conn->real_escape_string($_POST['description']);
    $serial = $conn->real_escape_string($_POST['serial_number']);
    $gate = $_POST['gate_no'];

    $sql = "INSERT INTO luggage_passes (item_description, serial_number, owner_name, gate_no) 
            VALUES ('$desc', '$serial', '$owner', '$gate')";

    if ($conn->query($sql)) {
        $message = "<div class='alert alert-success'>Luggage Recorded Successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Luggage Tracking - GPMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm mx-auto" style="max-width: 550px;">
            <div class="card-header bg-dark text-white"><h4>Luggage / Property Entry</h4></div>
            <div class="card-body">
                <?php echo $message; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label>Owner Name</label>
                        <input type="text" name="owner_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Item Description (e.g., HP Laptop)</label>
                        <input type="text" name="description" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Serial Number / Asset Tag</label>
                        <input type="text" name="serial_number" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Gate</label>
                        <select name="gate_no" class="form-select">
                            <option value="1">Gate A</option>
                            <option value="2">Gate B</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-secondary">Back</a>
                        <button type="submit" name="add_luggage" class="btn btn-dark">Log Property</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>