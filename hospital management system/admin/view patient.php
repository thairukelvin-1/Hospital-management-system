<?php
include"conn.php"

?>


<html>
    <head>
        <style>
            section
            {
                display: flex;
            }
            table
            {
                margin-top: 50px;
                margin-left: 80px;
                width: 900px;
                font-size: 25px;
                text-align: center;
            }
            .space
            {
                
                margin-top: 11px;
                margin-left: 81px;
            
            }
            .tblcolor
            {
                width: 1000px;
                            padding-bottom: 30px;
                                background-color: darkcyan;
                                margin-left: 20px;
                                
            }
            input {
            height: 50px;
            font-size: 20px;
            padding: 10px;
            border: 2px solid #ccc;
            border-radius: 5px;
            width: 290px
        }
        .direction
        {
            font-size: 20px;
            margin-left: 50px;
            margin-top: 81px;
        }
            </style>
    </head>
    <body>
        <section>
            <article>
            <?php
include"newsidebar.php"

?>
            </article>
            <article>
                <div class="direction">
                Patient    >     View Patients
                </div>
                <div class="space">
    <input type="text" id="search" placeholder="Search by Secondname..." onkeyup="filterTable()">
                </div>
                <div class="tblcolor">
        <?php

$sql = "SELECT idno, firstname, secondname, age,dateadm FROM admittedpatient";
$result = $connection->query($sql);
if ($result->num_rows > 0) {
    // Display records in a table
    
    echo "<table id='patientTable' border='1'>";
    echo "<tr><th>idno</th><th>first Name</th><th>second name</th><th>Age</th><th>Date Admitted</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["idno"] . "</td>";
        echo "<td>" . $row["firstname"] . "</td>";
        echo "<td>" . $row["secondname"] . "</td>";
        echo "<td>" . $row["age"] . "</td>";
        echo "<td>" . $row["dateadm"] . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "No records found!";
}
        ?>
<div>
            </article>
        </section>
<script>
function filterTable() {
    let input = document.getElementById("search").value.toLowerCase();
    let table = document.getElementById("patientTable");
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) { // Skip the header row
        let secondNameCell = rows[i].cells[2]; // 3rd column = second name

        if (secondNameCell) {
            let secondName = secondNameCell.textContent.toLowerCase();
            rows[i].style.display = secondName.includes(input) ? "" : "none";
        }
    }
}

</script>
    </body>
    </html>