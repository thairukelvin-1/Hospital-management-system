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
<?php
include"conn.php";
if(isset($_POST['login']))
{
$uname=$_POST['uname'];
$pass=$_POST['password'];
 // Prepare and bind to prevent SQL injection
 $stmt = $connection->prepare("SELECT password FROM administratorcredentials WHERE username = ?");
 $stmt->bind_param("s", $uname);
 $stmt->execute();
 $stmt->store_result();

 if ($stmt->num_rows > 0) {
     // Username exists
     $stmt->bind_result($hashed_password);
     $stmt->fetch();

     // If passwords are hashed (recommended), verify like this:
     // if (password_verify($password, $hashed_password)) {
     
     if ($pass === $hashed_password) { // Replace with password_verify() if using hashed passwords
         header("location:dashboardb.php");
         // Redirect or start session here
     } else {
         $value="****Incorrect password****";
     }
 } else {
     $value="*****The username does not exist*****";
 }
}
?>
    <body>
        <form method="POST"  action="administrator login.php">
        <div class="message"   id="dissapear"  >
            <?php
               
            if(isset($value))
            {
                echo "<p>$value</p>";
            }
            ?>
            </div>
            <label>Username</label>
            <br><br>
            <input type="text"   name="uname"  >
            <br><br>
            <label>Password</label>
            <br>
            <input type="password"   name="password">
            <br><br><br><br>
            <input type="submit"    name="login"  value="login" >
            <br><br>
        </form>
        <script>
           var ss=document.getElementById("dissapear");
    setTimeout(function()  {
        ss.style.display="none";
    }, 3600);
        </script>
    </body>
    </html>