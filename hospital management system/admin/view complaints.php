<html>
    <head>
        <style>
            table
            {
                width: 1090px;
                text-align: center;
         margin-left: 70px; 
         font-size: 25px;
            }
            section
            {
                display: flex;
            }
            h3
            {
                text-align: center;
                font-size: 20px;   
            }
            .navigation
            {
                margin-top: 90px;
                margin-left: 30px;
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
            <div class="navigation">
            complaints     >    View complaints
            </div>
            <h3>Complaints from patients and hospital visitors</h3>
            <br>
    <?php
include"conn.php";
$sql = "SELECT email,complaints,complaintday FROM complaints";
$result = $connection->query($sql);
if ($result->num_rows > 0) {
    // Display records in a table
    
    echo "<table id='Complaints'>";
    echo "<table border='1'>";
    echo "<tr><th>Email</th><th>Complaints</th><th>Complaints Day</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["email"] . "</td>";
        echo "<td>" . $row["complaints"] . "</td>";
    
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "No records found!";
}
        ?>
        </article>
        <section>
    </body>
</html>