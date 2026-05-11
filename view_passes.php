<?php
session_start();
require_once('db.php');
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$search = "";
if (isset($_POST['search_btn'])) {
    $search = $conn->real_escape_string($_POST['search_term']);
}

// Fetch active individuals
$q_ind = "SELECT * FROM individual_passes WHERE status != 'Exited' AND (visitor_name LIKE '%$search%' OR id_number LIKE '%$search%') ORDER BY time_in DESC";
$res_ind = $conn->query($q_ind);

// Fetch active vehicles
$q_veh = "SELECT * FROM vehicle_passes WHERE status != 'Exited' AND (reg_number LIKE '%$search%' OR driver_name LIKE '%$search%') ORDER BY time_in DESC";
$res_veh = $conn->query($q_veh);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Active Passes - GPMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Current Gate Activity</h2>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <form method="POST" class="row g-2 mb-4">
            <div class="col-md-10">
                <input type="text" name="search_term" class="form-control" placeholder="Search by Name, ID, or Plate Number..." value="<?php echo $search; ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" name="search_btn" class="btn btn-primary w-100">Search</button>
            </div>
        </form>

        <h4>Visitors</h4>
        <table class="table table-bordered bg-white mb-5 shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>ID No</th>
                    <th>Time In</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $res_ind->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['visitor_name']; ?></td>
                    <td><?php echo $row['id_number']; ?></td>
                    <td><?php echo $row['time_in']; ?></td>
                    <td><a href="checkout.php?type=individual&id=<?php echo $row['pass_id']; ?>" class="btn btn-danger btn-sm">Checkout</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h4>Vehicles</h4>
        <table class="table table-bordered bg-white shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Plate Number</th>
                    <th>Driver</th>
                    <th>Time In</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $res_veh->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['reg_number']; ?></td>
                    <td><?php echo $row['driver_name']; ?></td>
                    <td><?php echo $row['time_in']; ?></td>
                    <td><a href="checkout.php?type=vehicle&id=<?php echo $row['vehicle_id']; ?>" class="btn btn-danger btn-sm">Checkout</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>