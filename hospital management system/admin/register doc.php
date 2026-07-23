<?php
include"conn.php";
?>

<?php
if(isset($_POST['adddoctor']))
{

    $id=$_POST['idno'];

    $fname=$_POST['fname'];

    $sname=$_POST['sname'];

    $age=$_POST['age'];

    $date=$_POST['date'];

$stmt = $connection->prepare("INSERT INTO adddoctor(idno, firstname,secondname,age,dateadm) VALUES (?, ?, ?,?,?)");
$stmt->bind_param("issis",$id,$fname,$sname, $age,$date);

if($stmt->execute())
{
    $value="registered sucesfuly";
}

}
?>

<html>
    <head>
        <style>
label
{
    padding-left: 30px;
    padding-right:50px;
}
input type
{
    width: 80px;
}
form
{
    border: 10px;
    border-color: antiquewhite;
    background-color:dimgray;
    width: 800px;
    margin-left: 340PX;
    margin-top: 90px;
    padding: 30PX;

}
section
{
    display: flex;
}
        </style>
    </head>
    <body>
        <section>
        <article>
    <?php
include"SIDEBAR.php"
?>
</article>
<article>
    <?php
    if(isset($value))
    {
        echo " <p>$value </p>  ";
    }
    ?>
        <form action="register doc.php"  method="post">
            <label>
                ID NO
            </label>
            <input type="text"  name="idno" placeholder="32233343"> 
            <label>
                First Name
            </label>
            <input type="text" name="fname" placeholder="kelvin">
            <br>
<br>
<br>
            <label>
second name
            </label>
            <input type="text" name="sname" placeholder="kimani">
            <label>
                Age
            </label>
            <input type="number"  name="age"   placeholder="41">
            <br>
            <br>
<br>
            <label>
                Date of admission
            </label>
            <input type="date"  name="date"  placeholder="10/3/2025">
            <BR>
            <BR>
            <input type="submit" value="Add Doctor"   name="adddoctor">
        </form>
</article>
        </section>
    </body>
</html>