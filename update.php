<?php
$con=mysqli_connect("localhost","root","","computer");
if(!$con)
{
    die("Database connection failed");
}
$id=$_GET['id'];
$qry="SELECT * FROM info WHERE ER_NO=$ER_NO";
$result=mysqli_query($con,$qry);
$row=mysqli_fetch_assoc($result);
?>

<form method="post">
    <input type="hidden" name="ER_NO" value="<?php echo $row['ER_NO']; ?>">
    Name:
    <input type="text" name="NAME" value="<?php echo $row['NAME']; ?>">
    <br><br>
    City:
    <input type="text" name="DEPT" value="<?php echo $row['DEPT']; ?>">
    <br><br>
    <input type="submit" name="update" value="Update Record">
</form>

<?php

if(isset($_POST['update']))
{
    $id=$_POST['ER_NO'];
    $name=$_POST['NAME'];
    $city=$_POST['DEPT'];

    $qry="UPDATE info
          SET NAME='$NAME', DEPT='$DEPT'
          WHERE ER_NO=$ER_NO";

    if(mysqli_query($con,$qry))
    {
        echo "Record updated successfully";
    }
    else
    {
        echo "Error updating record";
    }
}

?>