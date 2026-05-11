<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About GPMS | TUM Project</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .hero-section { background: linear-gradient(rgba(0,74,153,0.9), rgba(0,74,153,0.9)); color: white; padding: 60px 0; border-bottom-left-radius: 50% 20%; border-bottom-right-radius: 50% 20%; }
        .card-about { border: none; border-radius: 15px; margin-top: -50px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="hero-section text-center">
    <div class="container">
        <h1>Gate Pass Management System</h1>
        <p class="lead">A Digital Security Solution for Technical University of Mombasa</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-about p-5 bg-white">
                <div class="text-center mb-4">
                    <i class="fas fa-university fa-3x text-primary mb-3"></i>
                    <h4 class="fw-bold">Project Details</h4>
                    <hr class="mx-auto" style="width: 50px; height: 3px; background: #004a99;">
                </div>
                
                <div class="row g-4">
                    <div class="col-sm-6">
                        <label class="text-muted small">DEVELOPED BY</label>
                        <p class="fw-bold text-uppercase">Dennis Njoroge Ng’ang’a</p>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small">REGISTRATION NUMBER</label>
                        <p class="fw-bold">BTIT/686J/2022</p>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small">ACADEMIC SUPERVISOR</label>
                        <p class="fw-bold text-uppercase">Mr. Edwin Mwangi</p>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small">INSTITUTION</label>
                        <p class="fw-bold">Technical University of Mombasa</p>
                    </div>
                </div>

                <div class="mt-5 p-3 rounded bg-light border-start border-primary border-4">
                    <p class="mb-0 italic small text-muted">
                        "This project was developed to automate the manual gate entry processes at TUM, 
                        improving data accuracy, security response time, and reporting efficiency."
                    </p>
                </div>

                <div class="text-center mt-5">
                    <a href="dashboard.php" class="btn btn-primary px-4">Back to System</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>