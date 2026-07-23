<?php
include "conn.php";
?>

<?php
if (isset($_POST['addpatient'])) {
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
    $check = $connection->prepare("SELECT * FROM admittedpatient WHERE idno = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $value = "**The patient with this ID already exists!**";
    }
    else
    {
    $stmt = $connection->prepare("INSERT INTO admittedpatient(idno, firstname, secondname, age, dateadm) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issis", $id, $fname, $sname, $age, $date);

    if ($stmt->execute()) {
        $value = "****Patient admitted successfully*****";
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
        
        form {
            border: 10px solid antiquewhite;
            background-color:darkgrey;
            width: 900px;
            margin-left: 80px;
            margin-top: 10px;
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

        input {
            height: 30px;
            font-size: 18px;
            padding: 10px;
            border: 2px solid #ccc;
        border-radius: 5px;
            width: 100%;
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
            font-size: 25px;
            color: crimson;
        }
          .direction
          {
            margin-left: 410px;
            font-size: 23px;
            margin-top: 78px;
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
        
    <div class="direction">
    Patient   >   Admitt  New  Patient
    </div>
            <form action="newadmitpatient.php" method="post">
            <div class="message" id="dissapear"  >
            
            <?php if (isset($value)) { echo "<p>$value</p>"; } ?>
    </div>
                <label>ID NO</label>
                <input type="number" name="idno" id="idno" placeholder="7896895" onkeydown="return moveNext(event, 'fname')">

                <label>First Name</label>
                <input type="text" name="fname" id="fname" placeholder="Veronica" onkeydown="return moveNext(event, 'sname')">

                <br>
            <br>
            
                <label>Second Name</label>
                <input type="text" name="sname" id="sname" placeholder="Wambui" onkeydown="return moveNext(event, 'age')">

                <label>Age</label>
                <input type="number" name="age" id="age" placeholder="30" onkeydown="return moveNext(event, 'date')">

                <br>
            <br>
            <br>
        

                <label>Date of Admission</label>
                <input type="date" name="date" id="date" onkeydown="return moveNext(event, 'submit')">

                <br>
            <br>
        

                <input type="submit" value="Add Patient" name="addpatient" id="submit">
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
