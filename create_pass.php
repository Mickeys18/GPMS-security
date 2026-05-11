<?php
require_once('security_check.php'); // Ensures user is logged in
require_once('db.php');

$message = "";

if (isset($_POST['issue_pass'])) {
    // Collect common data
    $type = $_POST['visitor_type']; // 'Individual' or 'Vehicle'
    $gate = $conn->real_escape_string($_POST['gate_no']);
    $name = $conn->real_escape_string($_POST['name']); // Visitor or Driver name

    if ($type == 'Individual') {
        $id_no = $conn->real_escape_string($_POST['id_number']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $purpose = $conn->real_escape_string($_POST['purpose']);

        $sql = "INSERT INTO individual_passes (visitor_name, id_number, phone, purpose, gate_no) 
                VALUES ('$name', '$id_no', '$phone', '$purpose', '$gate')";
    } else {
        // Vehicle Specific Data
        $reg_number = $conn->real_escape_string($_POST['reg_number']);

        // Updated SQL to match the columns we ensured in Step 1
        $sql = "INSERT INTO vehicle_passes (reg_number, driver_name, gate_no) 
                VALUES ('$reg_number', '$name', '$gate')";
    }

    if ($conn->query($sql)) {
        $message = "<div class='alert alert-success'>Gate Pass Issued Successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Database Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Issue Gate Pass | GPMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script>
        // Toggle fields based on selection
        function toggleFields() {
            var type = document.getElementById("visitor_type").value;
            document.getElementById("individual_fields").style.display = (type === "Individual") ? "block" : "none";
            document.getElementById("vehicle_fields").style.display = (type === "Vehicle") ? "block" : "none";
        }
    </script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow mx-auto" style="max-width: 600px;">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Create New Gate Pass</h4>
            </div>
            <div class="card-body">
                <?php echo $message; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Gate Number</label>
                        <select name="gate_no" class="form-select" required>
                            <option value="Gate 1">Main Gate (Gate 1)</option>
                            <option value="Gate 2">Back Gate (Gate 2)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pass Category</label>
                        <select name="visitor_type" id="visitor_type" class="form-select" onchange="toggleFields()" required>
                            <option value="Individual">Individual Visitor</option>
                            <option value="Vehicle">Vehicle Entry</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Name (Visitor/Driver)</label>
                        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                    </div>

                    <!-- Fields for Individuals -->
                    <div id="individual_fields">
                        <div class="mb-3">
                            <label class="form-label">ID Number</label>
                            <input type="text" name="id_number" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Purpose of Visit</label>
                            <textarea name="purpose" class="form-control"></textarea>
                        </div>
                    </div>

                    <!-- Fields for Vehicles -->
                    <div id="vehicle_fields" style="display:none;">
                        <div class="mb-3">
                            <label class="form-label">Registration Number (Plate)</label>
                            <input type="text" name="reg_number" class="form-control" placeholder="e.g. KAA 001A">
                        </div>
                    </div>

                    <button type="submit" name="issue_pass" class="btn btn-primary w-100">Generate Pass</button>
                    <div class="text-center mt-3">
                        <a href="dashboard.php" class="text-muted">Return to Dashboard</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>