<?php
session_start();
require_once('db.php');
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : date('Y-m-01');
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : date('Y-m-d');

// Query to join Individual and Vehicle logs for a unified report
$query = "SELECT visitor_name as name, id_number as detail, time_in, time_out, 'Individual' as category, status 
          FROM individual_passes 
          WHERE DATE(time_in) BETWEEN '$start_date' AND '$end_date'
          UNION 
          SELECT driver_name as name, reg_number as detail, time_in, time_out, 'Vehicle' as category, status 
          FROM vehicle_passes 
          WHERE DATE(time_in) BETWEEN '$start_date' AND '$end_date'
          ORDER BY time_in DESC";

$results = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>GPMS Reports | TUM</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        @media print { .no-print { display: none; } }
        .report-header { border-bottom: 2px solid #004a99; margin-bottom: 20px; padding-bottom: 10px; }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="report-header d-flex justify-content-between align-items-center">
            <div>
                <h2 class="text-primary">Gate Pass Management System</h2>
                <p class="mb-0">Technical University of Mombasa - Security Department</p>
            </div>
            <div class="no-print">
                <a href="dashboard.php" class="btn btn-secondary">Dashboard</a>
                <button onclick="window.print()" class="btn btn-success">Print Report</button>
            </div>
        </div>

        <div class="card p-3 mb-4 no-print shadow-sm">
            <form method="POST" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Filter Records</button>
                </div>
            </form>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Showing records from <?php echo $start_date; ?> to <?php echo $end_date; ?></h5>
                <table class="table table-bordered table-striped mt-3">
                    <thead class="table-dark">
                        <tr>
                            <th>Name/Driver</th>
                            <th>ID/Plate</th>
                            <th>Category</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($results->num_rows > 0): ?>
                            <?php while($row = $results->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['detail']; ?></td>
                                <td><?php echo $row['category']; ?></td>
                                <td><?php echo date('d M, Y H:i', strtotime($row['time_in'])); ?></td>
                                <td><?php echo ($row['time_out']) ? date('d M, Y H:i', strtotime($row['time_out'])) : '---'; ?></td>
                                <td>
                                    <span class="badge <?php echo ($row['status'] == 'Exited') ? 'bg-success' : 'bg-warning'; ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center">No records found for these dates.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>