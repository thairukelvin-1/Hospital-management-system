<html>
<head>
    <style>
        .profile-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 10px 15px;
            margin: 10px;
            width: fit-content;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            gap: 20px;
            font-family: Arial, sans-serif;
        }
        .profile-item {
            font-weight: bold;
        }
        .profile-value {
            font-weight: normal;
        }
        table {
            width: 50%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 23px;
            text-align: left;
            font-family: Arial, sans-serif;
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ccc;
        }
        th {
            background-color: #f2f2f2;
        }
        body a
        {
            color: crimson;
            font-size: 25px;
        }
        .message
        {
        
            text-align: center;
            font-size: 19px;
            color: crimson;
        } 
    </style>
</head>
<body>

<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('location: login.php');
    exit();
}

$patientusername = $_SESSION['username'];

include "conn.php";

// Fetch records for the logged-in patient
$sql = "SELECT idno, firstname, secondname, username FROM confirmappointments WHERE username = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("s", $patientusername);
$stmt->execute();
$result = $stmt->get_result();

// Display each record in a horizontal profile style
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<p><strong>Patient's Profile</strong></p>";
        echo "<table>";
        echo "<tr><th>Field</th><th>Details</th></tr>";
        echo "<tr><td>ID No</td><td>{$row['idno']}</td></tr>";
        echo "<tr><td>First Name</td><td>{$row['firstname']}</td></tr>";
        echo "<tr><td>Second Name</td><td>{$row['secondname']}</td></tr>";
        echo "<tr><td>Username</td><td>{$row['username']}</td></tr>";
        echo "</table>";
    }
} else {
    echo "No appointments found for your account.";
}

$stmt->close();
$connection->close();
?>
<br><br><br><br>
<?php
if (!isset($patientusername)) {
    session_start();
    $patientusername = $_SESSION['username'];
}

include "conn.php";

$sql = "SELECT ConfirmAppointmentDay FROM confirmappointments WHERE username = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("s", $patientusername);
$stmt->execute();
$result = $stmt->get_result();

// Styling
echo"<style>
    .confirmation-card {
        border: 2px solid #4CAF50;
        border-radius: 10px;
        padding: 20px;
        margin: 20px;
        width: fit-content;
        font-family: Arial, sans-serif;
        background-color: #f0fff0;
        box-shadow: 0 2px 6px rgba(0, 128, 0, 0.2);
    }
    .confirmation-title {
        font-size: 18px;
        font-weight: bold;
        color: #2e7d32;
        margin-bottom: 10px;
    }
</style>";

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<div class='confirmation-card'>";
        echo "<div class='confirmation-title'>Confirmed Appointment Date</div>";
        echo "<div>your appointments is {$row['ConfirmAppointmentDay']}</div>";
        echo "</div>";
    }
} else {
    $value="**No confirmed appointment yet,appointment are available  after only 1hr after you book** " ;
}

$stmt->close();
$connection->close();
?>
<div class="message" id="dissapear" >
    <?php if (isset($value)) { echo "<p>$value</p>"; } ?>
</div>
<a href="homepage.php">Back</a>;
</body>
</html>

