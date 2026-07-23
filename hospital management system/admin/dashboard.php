<?php
include"conn.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            display: flex;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #f8f9fa;
            padding: 20px;
        }
        .content {
            flex-grow: 1;
            padding: 20px;
        }
        .dashboard-box {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
        }
    </style>
</head>
<body>
   
    <div class="content">
        <h2>Overview</h2>
        <div class="row">
            <div class="col-md-6">
                <div class="card bg-primary text-white p-3 dashboard-box">Total Doctors</div>
            </div>
            <div class="col-md-6">
                <div class="card bg-success text-white p-3 dashboard-box">Admitted patients</div>
            </div>
            <div class="col-md-6 mt-4">
                <div class="card bg-warning text-white p-3 dashboard-box">Total nurses</div>
            </div>
            <div class="col-md-6 mt-4">
                <div class="card bg-danger text-white p-3 dashboard-box">Total apointments</div>
            </div>
        </div>
    </div>
</body>
</html>