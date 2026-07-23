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
        $doctor = $result->fetch_assoc();
        $stmt->close();
    } else {
        echo "Error: " . $connection->error;
    }
}
?>

<html>
    <head>
        <style>
            table {
                width: 50%;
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
        </style>
    </head>
    <body>
        <form method="post">
            <label>Enter ID Number:</label>
            <input type="text" name="idno" placeholder="33374739" required>
            <input type="submit" name="search" value="Search">
        </form>

        <?php if ($doctor): ?>
        <h3>Doctor Details</h3>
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
        <?php endif; ?>
    </body>
</html>
