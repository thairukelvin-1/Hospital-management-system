<html>
    <head>
        <style>
            form
{

    background-color: darkslateblue;
    width: min-content;
    font-size: 30px;
    padding: 34px;
    margin-top: 170px;
    margin-left: 520px;
    padding-top: 50px;
}
input
{
    width: 550px;
    height: 50px;
}
.message
        {
            margin-top: 0px;
            margin-left: 20px;
            text-align: center;
            font-size: 19px;
            color: crimson;
        }
        body {
            background-image: url('https://media.istockphoto.com/id/2153813386/photo/hospital-teamwork-and-doctors-with-folder-tablet-and-brainstorming-for-healthcare-and.jpg?s=1024x1024&w=is&k=20&c=5t8SiP4fSgVCbeZ3PnMTjEWbvpjSPPxFgSB2VRwCmsg=');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
        }
            </style>
    </head>
    <body>
        <?php
        session_start();
        include"conn.php";
if(isset($_POST['login']))
{
    $uname=$_POST['uname'];
    $pass=$_POST['pass'];
     // Check if username exists
     $stmt = $connection->prepare("SELECT * FROM confirmappointments WHERE username = ?");
     $stmt->bind_param("s", $uname);
     $stmt->execute();
     $result = $stmt->get_result();
 
     // If username found
     if ($result->num_rows > 0) {
         $row = $result->fetch_assoc();
         
         // Check password
         if ($row['pasword'] == $pass) {
            
            $_SESSION['username']=$uname;
            header("location:appointment profile.php");
         } else {
             $value="The passsword is incorect";
         }
     } else {
        $value="The username does not exist";
     }
 
}
        ?>
        <form method="POST"  action="confirm appointment.php">
        <div class="message"  id="dissapear"  >
            <?php
               
            if(isset($value))
            {
                echo "<p>$value</p>";
            }
            ?> 
        </div>
<label>username </label>
<br>
<input type="text" name="uname">
<br>
<label>password </label>
<br>
<input type="password" name="pass">
<br><br>
<input type="submit" name="login">
        </form>
        <script>
           var ss=document.getElementById("dissapear");
    setTimeout(function()  {
        ss.style.display="none";
    }, 3600);
        </script> 
    </body>
    </html>