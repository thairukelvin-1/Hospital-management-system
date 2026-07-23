<!DOCTYPE html>
<?php
include"conn.php";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.2);
            width: 600px;
        }

        .form-group {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        label {
            font-size: 18px;
            font-weight: bold;
            width: 45%;
            text-align: right;
            padding-right: 10px;
        }

        input {
            width: 50%;
            height: 40px;
            font-size: 16px;
            padding: 8px;
            border: 2px solid #ccc;
            border-radius: 5px;
        }

        input:focus {
            border-color: #007bff;
            outline: none;
        }

        .form-description {
            font-size: 16px;
            margin-bottom: 10px;
            font-weight: bold;
            text-align: center;
        }

        .submit-btn {
            background-color: #007bff;
            color: white;
            font-size: 18px;
            padding: 12px;
            border: none;
            cursor: pointer;
            width: 100%;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 15px;
        }

        .submit-btn:hover {
            background-color: #0056b3;
        }
        
        .marquee-container {
            width: 100%;
            background-color: #007bff;
            color: white;
            font-size: 18px;
            padding: 10px;
            text-align: center;
            font-weight: bold;
            overflow: hidden;
            white-space: nowrap;
        }

        .marquee {
            display: inline-block;
            animation: marquee 10s linear infinite;
        }

        @keyframes marquee {
            from { transform: translateX(100%); }
            to { transform: translateX(-100%); }
        }
        .message
        {
        
            text-align: center;
            font-size: 19px;
            color: crimson;
        }
        body {
            background-image: url('https://media.istockphoto.com/id/2153813386/photo/hospital-teamwork-and-doctors-with-folder-tablet-and-brainstorming-for-healthcare-and.jpg?s=1024x1024&w=is&k=20&c=5t8SiP4fSgVCbeZ3PnMTjEWbvpjSPPxFgSB2VRwCmsg=');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
        }
    </style>
</head>
<body>
<?php
if (isset($_POST['book'])) {
    $id = $_POST['idno'];
    $fname = $_POST['fname'];
    $sname = $_POST['sname'];
    $doctortype = $_POST['doctortype'];
    $uname = $_POST['uname'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    if (empty($id) || empty($fname) || empty($sname) || empty($doctortype) || empty($uname) || empty($password) || empty($cpassword)) {
        $value = "**Please fill in all fields before submitting.**";
    }

    else
    {
// Check for duplicate ID
$check = $connection->prepare("SELECT * FROM admittedpatient WHERE idno = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    $value = "**The  IDNO already exists!**";
}
else
    {
        $check = $connection->prepare("SELECT * FROM doctorappointments WHERE username = ?");
$check->bind_param("s", $uname);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    $value = "**The  Username already exists!**";
}
    $stmt = $connection->prepare("INSERT INTO doctorappointments(idno, firstname, secondname,Doctortype,username,pasword,cpasword,Bookdate) VALUES (?,?, ?, ?, ?, ?,?,NOW())");
    $stmt->bind_param("issssss", $id, $fname, $sname, $doctortype, $uname,$password,$cpassword);

    if ($stmt->execute()) {
        $value = "Appointment booked successfully";
    }
}
    }
}
?>
    <div class="form-container">
<div class="message" id="dissapear" >
    <?php if (isset($value)) { echo "<p>$value</p>"; } ?>
</div>
        <form action="book doctor appointment.php" method="post">
        <div class="marquee-container">
        <div class="marquee">Login after 1 hour to confirm your appointment!</div>
    </div>

            <div class="form-group">
                <label>ID NO</label>
                <input type="text" name="idno" placeholder="Enter your ID No">
            </div>

            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="fname" placeholder="Enter your First Name">
            </div>

            <div class="form-group">
                <label>Second Name</label>
                <input type="text" name="sname" placeholder="Enter your Second Name">
            </div>

            <div class="form-group">
                <label>Type of Doctor</label>
                <input type="text" name="doctortype" placeholder="Enter Doctor Type">
            </div>

            <p class="form-description">Enter your desired username and password for login</p>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="uname" placeholder="Enter your username">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password">
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="cpassword" placeholder="Confirm your password">
            </div>

            <input type="submit" value="Book Appointment" class="submit-btn" name="book">
        </form>
    </div>
    <script>
           var ss=document.getElementById("dissapear");
    setTimeout(function()  {
        ss.style.display="none";
    }, 3600);
        </script>
</body>
</html>
