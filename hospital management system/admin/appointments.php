<html>
    <head>
        <style>
            section
            {
                display: flex;
            }
            .space
            {
                margin-top: 90px;
                margin-left: 30px;
            }
            input
            {
                height: 30px;
                width: 270px;
                margin-left: 30px;
            }
            form
            {
                font-size: 25px;
                text-align: center;
                background-color: antiquewhite;
            }
label
{
    margin-left: 30px;
}
table
{
    width: 1000px;
    margin-left: 70px;
    text-align: center;
}
h3
{
    font-size: 20PX;
    text-align: center;
}
select
{
    width: 270px;
}
.message
        {
            margin-top: 0px;
            margin-left: 20px;
            text-align: center;
            font-size: 25px;
            color: crimson;
        }
      </style>


    </head>
<body>
    <section>
        <article>
        <?php
        include"newsidebar.php";
            if(isset($_POST['confirmappointment'])) {
                // Get the selected ID number and date/time
                $idno = $_POST['idno'];
                $datetime = $_POST['datetime'];
                
                // Fetch the details of the selected doctor
                include "conn.php";  // Assuming this includes your DB connection
                $sql = "SELECT idno, firstname, secondname, doctortype,username,pasword FROM doctorappointments WHERE idno = ?";
                $stmt = $connection->prepare($sql);
                $stmt->bind_param("i", $idno);  // Bind the ID number
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $firstname = $row['firstname'];
                    $secondname = $row['secondname'];
                    $doctortype = $row['doctortype'];
                    $username=$row['username'];
                    $pass=$row['pasword'];
                    // Insert into the confirmdoctorappointments table
                    $insert_sql = "INSERT INTO confirmappointments(idno, firstname, secondname, doctortype, ConfirmAppointmentday,username,pasword) 
                                   VALUES (?, ?, ?, ?, ?,?,?)";
                    $insert_stmt = $connection->prepare($insert_sql);
                    $insert_stmt->bind_param("issssss", $idno, $firstname, $secondname, $doctortype, $datetime, $username,$pass);
                    $insert_stmt->execute();
                    
                    // Delete from doctorappointments table
                    $delete_sql = "DELETE FROM doctorappointments WHERE idno = ?";
                    $delete_stmt = $connection->prepare($delete_sql);
                    $delete_stmt->bind_param("i", $idno);
                    $delete_stmt->execute();
                    if($delete_stmt->execute())
                    {
                        $value="****The patient has been booked and he has been assighned the appoinment time with the doctor******";
                    }
                    
                    // Redirect to refresh the page or show success message
                    //header("Location: appointments.php");
                    
                }
            }
            ?>
        </article>
        <article>
            <div class="space">
                Apppointments      >       Confirm appointments
                <br><br>
    <form actin="appointments.php"   method="post" >
    <div class="message" id="dissapear"  > 
        <?php
        if(isset($value))
        {
            echo "<p> $value</p>";
        }
        ?>
    </div>
        <label>SELECT ID NO</label>
        <select name="idno" required>
                            <option value="">Select ID</option>
                            <?php
                                include "conn.php";  // Assuming this includes your DB connection
                                $sql = "SELECT idno FROM doctorappointments";
                                $result = $connection->query($sql);
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<option value='" . $row['idno'] . "'>" . $row['idno'] . "</option>";
                                    }
                                } else {
                                    echo "<option>No IDs found</option>";
                                }
                            ?>
                        </select>
        <label>Date/time</label>
        <input type="datetime-local" name="datetime"  placeholder="enter the date and time for the appointment">
<br><br>
<input type="submit"  name="confirmappointment"   value="Confirm Appointment">
    </form>
    <br>
    <br><br><BR><br>
    <h3>Pending Doctor Appointments Bookings
<?php
include"conn.php";
$sql = "SELECT idno, firstname, secondname,Doctortype,Bookdate,username,pasword FROM doctorappointments";
$result = $connection->query($sql);
if ($result->num_rows > 0) {
    // Display records in a table

    echo "<table id='doctorTable'>";
    echo "<table border='1'>";
    
    echo "<tr><th>idno</th><th>first Name</th><th>second name</th><th>Doctortype</th><th>Appointment Booking Day</th><th>Username</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["idno"] . "</td>";
        echo "<td>" . $row["firstname"] . "</td>";
        echo "<td>" . $row["secondname"] . "</td>";
        echo "<td>" . $row["Doctortype"] . "</td>";
        echo "<td>" . $row["Bookdate"] . "</td>";
        echo "<td>" . $row["username"] . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "No records found!";
}

        ?>  
        </article>
</div>
    </section> 
    <script>
           var ss=document.getElementById("dissapear");
    setTimeout(function()  {
        ss.style.display="none";
    }, 3600);
        </script>
</body>


</html>