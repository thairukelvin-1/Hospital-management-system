<!DOCTYPE html>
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
            width: 200px;
            height: 100vh;
            background-color: black;
            padding: 20px;
        }

        .sidebar ul {
            list-style-type: none;
            padding: 0;
        }

        .sidebar li {
            color: antiquewhite;
            text-align: left;
            padding: 20px;
            cursor: pointer;
        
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
        }
    </style>
</head>
<body>

<div class="sidebar">
    <ul>
        <li><a href="#">Dashboard</a></li>
        <li onclick="toggleMenu('doctorMenu')">Doctor </li>
        <ul id="doctorMenu" class="submenu">
            <li><a href="#">Add Doctor</a></li>
            <li><a href="#">Remove Doctor</a></li>
            <li><a href="#">View doctor</a></li>
        </ul>

        <li onclick="toggleMenu('patientMenu')">Patient  </li>
        <ul id="patientMenu" class="submenu">
            <li><a href="#">View Patient</a></li>
            <li><a href="#">discharge patient</a></li>
        </ul>

        <li onclick="toggleMenu('nurseMenu')">Nurses  </li>
        <ul id="nurseMenu" class="submenu">
            <li><a href="#">Add Nurse</a></li>
            <li><a href="#">View Nurses</a></li>
            <li><a href="#">Remove Nurses</a></li>
        </ul>

        <li onclick="toggleMenu('complaintMenu')">View Complaints  </li>
        <ul id="complaintMenu" class="submenu">
            <li><a href="#">Open Complaints</a></li>
            <li><a href="#">Resolved Cases</a></li>
        </ul>
    </ul>
</div>

<script>
    function toggleMenu(id) {
        var menu = document.getElementById(id);
        if (menu.style.display === "block") {
            menu.style.display = "none";
        } else {
            menu.style.display = "block";
        }
    }
</script>

</body>
</html>