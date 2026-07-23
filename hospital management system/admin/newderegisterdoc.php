<?php
include "conn.php"; // Ensure this file correctly initializes the $connection variable

$doctor = null;

if (isset($_POST['search'])) {
    $idno = $_POST['idno'];

    // SQL query to get doctor details
    $sql = "SELECT * FROM adddoctor WHERE idno = ?";
    $stmt = $connection->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $idno);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows < 1)
    
        {
            $value=" The Doctor is not registered in this hospital";
        }
        $doctor = $result->fetch_assoc();
        $stmt->close();
    } else {
        echo "Error: " . $connection->error;
    }
}

if (isset($_POST['delete'])) {
    $idno = $_POST['idno'];

    // First, retrieve the doctor details before deleting
    $sql = "SELECT * FROM adddoctor WHERE idno = ?";
    $stmt = $connection->prepare($sql);
   
    if ($stmt) {
        $stmt->bind_param("i", $idno);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $doctor = $result->fetch_assoc();
        $stmt->close();

        if ($doctor) {
            // Insert the doctor record into deregistered_doctors before deleting
            $sql = "INSERT INTO deregistereddoc (idno, firstname, secondname, age, datederegistered) VALUES (?, ?, ?, ?, NOW())";
            $stmt = $connection->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("issi", $doctor['idno'], $doctor['firstname'], $doctor['secondname'], $doctor['age']);//, $doctor['dateadm']);
                if ($stmt->execute()) {
                    // Proceed with deletion
                    $sql = "DELETE FROM adddoctor WHERE idno = ?";
                    $stmt = $connection->prepare($sql);

                    if ($stmt) {
                        $stmt->bind_param("i", $idno);
                        if ($stmt->execute()) {
                            $value="The Doctor has been deregistered from the  Hospital";
                            
                            $doctor = null; // Clear data after deletion
                        } else {
                            $value="The Doctor is not registered in the hospital//check idno";
                        }
                        $stmt->close();
                    }
                } else {
                    echo "<p style='color: red;'>Error saving record to deregistered_doctors: " . $stmt->error . "</p>";
                }
        
            }
        } else {
            $value="The Doctor is not registered in the hospital//check idno";
        }
    } else {
        echo "Error: " . $connection->error;
    }
}
?>

<html>
    <head>
        <style>
            table {
                width: 60%;
                border-collapse: collapse;
                margin: 20px 0;
                font-size: 18px;
                text-align: left;
                
            }
            th, td {
                padding: 10px;
                border: 1px solid #ddd;
            }
            th {
                background-color: #f2f2f2;
            }
            section
            {
display: flex;
            }
            .space
            {
                margin-top: 60px;
                margin-left: 100px;
            }
            input {
            height: 50px;
            font-size: 20px;
            padding: 10px;
            border: 2px solid #ccc;
            border-radius: 5px;
            width: 190px
        }
        label
        {
            font-size: 20px;  
        }
        .message
        {
            color: crimson;
            margin-left: 60px;
            font-size: 25px;
        }
        </style>
    </head>
    <body>
        <section>
        <article>
            <?php
            include"newsidebar.php";
            ?>
        </article>
        <div class="space">
        <article>
        <div class="message" id="dissapear">
            <?php
            if(isset($value))
            (
        print  "<p>$value</P>"
        
                )
            ?>
            </div>
            <br>
        <div class="direction">
            Doctor   >    Deregister A Doctor.
            </div>
            <br><br>
           
        <form method="post">
            <label>Enter ID Number:</label>
            <input type="number" name="idno" placeholder="33374739" required>
            <input type="submit" name="search" value="Search">
        </form>

        <?php if ($doctor): ?>
            <br>
            <br>
            <br>
            <br>
            <br>
        <h3>Doctor Details</h3>
        <br>
        <table>
            <tr>
                <th>ID No</th>
                <th>First Name</th>
                <th>Second Name</th>
                <th>Age</th>
                <th>Date Admitted</th>
            </tr>
            <tr>
                <td><?php echo $doctor['idno']; ?></td>
                <td><?php echo $doctor['firstname']; ?></td>
                <td><?php echo $doctor['secondname']; ?></td>
                <td><?php echo $doctor['age']; ?></td>
                <td><?php echo $doctor['dateadm']; ?></td>
            </tr>
        </table>

        <!-- Delete Form -->
        <form method="post">
            <input type="hidden" name="idno" value="<?php echo $doctor['idno']; ?>">
            <input type="submit" name="delete" value="Delete" style="background-color: red; color: white;">
        </form>
        <?php endif; ?>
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