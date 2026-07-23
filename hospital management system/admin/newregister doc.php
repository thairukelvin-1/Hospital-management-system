<?php include "conn.php"; ?>

<?php
if (isset($_POST['adddoctor'])) {
    $id = $_POST['idno'];
    $fname = $_POST['fname'];
    $sname = $_POST['sname'];
    $age = $_POST['age'];
    $date = $_POST['date'];
    if (empty($id) || empty($fname) || empty($sname) || empty($age) || empty($date)) {
        $value = "**Please fill in all fields before submitting.**";
    }
    else
    {
  // Check for duplicate ID
    $check = $connection->prepare("SELECT * FROM adddoctor WHERE idno = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $value = "**A doctor with this ID already exists!**";
    }
    else
    {
    $stmt = $connection->prepare("INSERT INTO adddoctor(idno, firstname, secondname, age, dateadm) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issis", $id, $fname, $sname, $age, $date);

 if ($stmt->execute()) {
        $value = "**Doctor Registered to the Hospital successfully**";
    }
}
    }
}
?>

<html>
<head>
    <style>
        label {
            padding-left: 30px;
            padding-right: 50px;
        }
        input {
            height: 30px;
            font-size: 18px;
            padding: 10px;
            border: 2px solid #ccc;
            border-radius: 5px;
            width: 100%;
        }
        form {
            border: 10px solid antiquewhite;
            background-color:darkgrey;
            width: 900px;
            margin-left: 80px;
            margin-top: 0px;
            padding: 40px;
            height: 65vh;
            font-size: 25px;
            border-radius: 10px;
            box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.2);  
            

        }
        section {
            display: flex;
        }
        label {
            font-size: 22px;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input:focus {
            border-color: black;
            outline: none;
        }
        .message
        {
            margin-top: 0px;
            margin-left: 20px;
            text-align: center;
            font-size: 19px;
            color: crimson;
        }
        .direction
        {
            margin-left: 300px;
        margin-top: 60px;
        }
    </style>
    <script>
        function moveNext(event, nextFieldId) {
            if (event.key === "Enter") {
                event.preventDefault();
                document.getElementById(nextFieldId).focus();
            }
        }
     
    </script>
</head>
<body>
    <section>
        <article>
            <?php include "newSIDEBAR.php"; ?>
        </article>
        <article>
           
            <br>
            <div class="direction">
            Doctor   >    Register New Doctor.
            </div>
            <form action="newregister doc.php" method="post">
            <div class="message" id="dissapear">
            <?php if (isset($value)) { echo "<p>$value</p>"; } ?>
            
            </div>
                <label>ID NO</label>
                <input type="text" name="idno" id="idno" placeholder="32233343" onkeydown="return moveNext(event, 'fname')">

                <label>First Name</label>
                <input type="text" name="fname" id="fname" placeholder="kelvin" onkeydown="return moveNext(event, 'sname')">

                <br><br>

                <label>Second Name</label>
                <input type="text" name="sname" id="sname" placeholder="kimani" onkeydown="return moveNext(event, 'age')">

                <label>Age</label>
                <input type="number" name="age" id="age" placeholder="41" onkeydown="return moveNext(event, 'date')">

                <br><br><br>

                <label>Date of Admission</label>
                <input type="date" name="date" id="date" onkeydown="return moveNext(event, 'submit')">

                <br><br>

                <input type="submit" value="Add Doctor" name="adddoctor" id="submit">
            </form>
        </article>
    </section>
    <script>
           var ss=document.getElementById("dissapear");
    setTimeout(function()  {
        ss.style.display="none";
    }, 3600);
        </script>
</body>
</html>
