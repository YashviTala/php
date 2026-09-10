<form action="" method="post">
    <input type="text" name="name">
    <input type="text" name="dept">
    <input type="submit" name="submit">
</form>
<?php
$tea=mysqli_connect("localhost","root","","computer");
if(!$tea)
    {
        die("no connection");
    }
    if(isset($_POST['submit']))
        {
            $NAME=$_POST['NAME'];
            $DEPT=$_POST['DEPT'];
        }
    $qry = "insert into students(name,dept)values('$NAME','$DEPT')";
    if(mysqli_query($tea,$qry))
        {
            echo"insert";
        }
        ?>