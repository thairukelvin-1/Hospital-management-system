<html>
<head>
    <style>
        .navbar {
            height: 75px;
            width: 100%; /* Full width */
            background-color: darkslategray;
            left: 0px;
            top: 0px;
            position: fixed;
            display: flex;
            justify-content: space-between; /* Space between items */
            align-items: center;
            padding: 0 10px; /* Add some padding */
          margin-bottom: 0px;  
        }

        .navbar ul {
            display: flex;
            list-style-type: none;
            margin: 0;
            padding: 0;
        }

        .navbar li {
            margin-right: 40px;
            color: aliceblue;
            
        }

        /* Make the navbar responsive */
        @media (max-width: 768px) {
            .navbar ul {
                flex-direction: column; /* Stack items vertically on mobile */
                align-items: flex-start; /* Align items to the left */
            }

            .navbar li {
                margin-bottom: 8px; /* Add some margin to the bottom */
                margin-right: 0; /* No right margin for vertical items */
            }
        }
        .taitle
        {
            margin-left: 500px;
margin-top: 0px;
font-size: 22px;
color: antiquewhite;
        }
       .navbar a
        {
            color: aliceblue;
            text-decoration: none;

        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="taitle">Administarator  Account</div> <!-- Optional logo or branding -->
        <ul>
            <li><a href="Home.php">Home</a></li>
            
            <li><a href="../index.php">Log Out?</a></li>
        </ul>
    </div>
</body>
</html>
