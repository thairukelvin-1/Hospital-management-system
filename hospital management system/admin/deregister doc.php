<?php
include"conn.php";
if(isset($_POST['search']))
{
    $idno=$_POST['idno'];
}
?>
<html>
    <head>
        <style>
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
            include"newsidebar.php";
            ?>
        </article>
        <article>
        <form>
            <label>
enter idno
            </label>
            <input type="text"  name="idno"  placeholder="33374739">
            <input type="submit" name="search"  value="search">
        </form>
        <table>

        </table>
        </article>
        </section>
    </body>
</html>