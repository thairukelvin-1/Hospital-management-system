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
                margin-top: 30px;
                margin-left: 50px;
                width: 900px;
                font-size: 18px;
                text-align: center;
            }
            .space
            {
                margin-top: 11px;
                margin-left: 81px;
            }
            .boxa
            {
                width: 1000px;
background-color: darkcyan;
margin-left: 13px;
padding-bottom: 20px;
            }
            input {
            height: 50px;
            font-size: 20px;
            padding: 10px;
            border: 2px solid #ccc;
            border-radius: 5px;
            width: 190px
        }
.direction
{
    margin-left: 60px;
    font-size: 20px;
    margin-top: 80px;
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
            <br><br><br><br>
            <article>
            <div class="direction">
                Doctor  >   View Doctors
            </div>
                <div class="space">
    <input type="text" id="search" placeholder="Search by name..." onkeyup="filterTable()">
                </div>
                <div class="boxa">
        <?php

$sql = "SELECT idno, firstname, secondname, age,dateadm FROM adddoctor";
$result = $connection->query($sql);
if ($result->num_rows > 0) {
    // Display records in a table
    
   
    echo "<table id='doctorTable' border='1'>";
    echo "<tr><th>idno</th><th>first Name</th><th>second name</th><th>Age</th><th>Date registered</th></tr>";
    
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
                </div>
            </article>
        </section>
<script>
function filterTable() {
    let input = document.getElementById("search").value.toLowerCase();
    let table = document.getElementById("doctorTable");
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