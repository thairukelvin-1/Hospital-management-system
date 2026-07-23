<!DOCTYPE html>
<?php
include"navbar.php";
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar Menu</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            background-color: black;
            padding: 40px;
            margin-top: 14px;
        }

        .sidebar ul {
            list-style-type: none;
            padding: 0;
        }

        .sidebar li {
            color: antiquewhite;
            text-align: left;
            padding: 5px;
            cursor: pointer;
        font-size: 20px;
        margin-top: 30px;
        }

        .sidebar li:hover {
            background-color: #222;
        }

        .submenu {
            display: none;
            padding-left: 20px;
        }

        .submenu a {
            text-decoration: none;
            color: lightgray;
            display: block;
            padding: 5px 0;
        }

        .submenu a:hover {
            color: white;
    text-decoration: underline;
        }
        .dashboardtext a
        {
            color: antiquewhite;
            text-decoration: none;
        }
    
    </style>
</head>
<body>

<div class="sidebar">
    <ul>
        <div class="dashboardtext">
            <li><a href="dashboardb.php">Dashboard</a></li>
        </div>

        <li onclick="toggleMenu('doctorMenu', this)">
            Doctor <span class="arrow"></span>
        </li>
        <ul id="doctorMenu" class="submenu" style="display: none;">
            <li><a href="newregister doc.php">Add Doctor</a></li>
            <li><a href="newderegisterdoc.php">Remove Doctor</a></li>
            <li><a href="view doctor.php">View doctor</a></li>
        </ul>

        <li onclick="toggleMenu('patientMenu', this)">
            Patient <span class="arrow"></span>
        </li>
        <ul id="patientMenu" class="submenu" style="display: none;">
            <li><a href="view patient.php">View Patients</a></li>
            <li><a href="newadmitpatient.php">Admit patient</a></li>
            <li><a href="discharge patient.php">Discharge Patient</a></li>
        </ul>

        <li onclick="toggleMenu('nurseMenu', this)">
            Nurses <span class="arrow"></span>
        </li>
        <ul id="nurseMenu" class="submenu" style="display: none;">
            <li><a href="newregister nurse.php">Add Nurse</a></li>
            <li><a href="view nurse.php">View Nurses</a></li>
            <li><a href="newderegisternurse.php">Remove Nurses</a></li>
        </ul>

        <div class="dashboardtext">
            <li><a href="appointments.php">Doctor appointment booking</a></li>
            <li><a href="view complaints.php">Complaints</a></li>
        </div>
    </ul>
</div>

<script>
    let activeMenu = null;

    function toggleMenu(id, element) {
        if (activeMenu && activeMenu !== id) {
            document.getElementById(activeMenu).style.display = "none";
            document.querySelector(`[onclick="toggleMenu('${activeMenu}', this)"] .arrow`).textContent = "";
        }

        let menu = document.getElementById(id);
        let arrow = element.querySelector(".arrow");

        if (menu.style.display === "block") {
            menu.style.display = "none";
            arrow.textContent = ""; // Change back to right arrow
            activeMenu = null;
        } else {
            menu.style.display = "block";
            arrow.textContent = "▼"; // Change to down arrow
            activeMenu = id;
        }
    }
</script>

</body>
</html>
