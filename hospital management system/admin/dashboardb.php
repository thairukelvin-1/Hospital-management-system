<?php
include "conn.php";

// Fetch total doctors
$doctorQuery = "SELECT COUNT(*) as total FROM adddoctor";
$doctorResult = mysqli_query($connection, $doctorQuery);
$doctorData = mysqli_fetch_assoc($doctorResult);
$totalDoctors = $doctorData['total'];

// Fetch total nurses
$nurseQuery = "SELECT COUNT(*) as total FROM addnurse";
$nurseResult = mysqli_query($connection, $nurseQuery);
$nurseData = mysqli_fetch_assoc($nurseResult);
$totalNurses = $nurseData['total'];


$patientQuery = "SELECT COUNT(*) as total FROM admittedpatient";
$patientResult = mysqli_query($connection, $patientQuery);
$patientData = mysqli_fetch_assoc($patientResult);
$totalPatients = $patientData['total'];


$appointmentQuery = "SELECT COUNT(*) as total FROM doctorappointments";
$appointmentResult = mysqli_query($connection, $appointmentQuery);
$appointmentData = mysqli_fetch_assoc($appointmentResult);
$totalAppointments = $appointmentData['total'];

$complaintsquery="SELECT COUNT(*) as total FROM complaints";
$complaintResult = mysqli_query($connection, $complaintsquery);
$complaintdata=mysqli_fetch_assoc($complaintResult);
$totalcomplaints = $complaintdata['total'];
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
        .content {
            flex-grow: 1;
            padding: 20px;
           margin-top: 50px;
           color: black;
        }
        .dashboard-box {
            height: 150px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
        }
        .dashboard-box {
            height: 150px; /* Smaller height */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 22px; /* Ensuring text remains readable */
            font-weight: bold;
        }
        .complaint-box {
            height: 130px; /* Same height as other boxes */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: bold;
            background-color: #6f42c1; /* Unique color */
            color: white;
        }
    </style>
</head>
<body>
    <?php
    include"newsidebar.php";
    ?>
    <div class="content">
        <h2>Overview</h2>
        <div class="row">
            <div class="col-md-6">
                <div class="card bg-primary text-white p-3 dashboard-box">Total Doctors
                    <h3><?php echo $totalDoctors; ?></h3>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-success text-white p-3 dashboard-box">Admitted Patients
                    <h3><?php echo $totalPatients; ?></h3>
                </div>
            </div>
            <div class="col-md-6 mt-4">
                <div class="card bg-warning text-white p-3 dashboard-box">Total Nurses
                    <h3><?php echo $totalNurses; ?></h3>
                </div>
            </div>
            <div class="col-md-6 mt-4">
                <div class="card bg-danger text-white p-3 dashboard-box">Pending Doctor Appointments Bookings
                    <h3><?php echo $totalAppointments; ?></h3>
                </div>
              
              
            <div class="col-md-6 offset-md-3 mt-4"> 
                <div class="card p-3 complaint-box">Complaints from patients and visitors
                    <h3><?php echo $totalcomplaints; ?></h3>
                </div>
            </div>
    </div>
</body>
</html>