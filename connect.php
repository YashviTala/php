<?php
$con=mysqli_connect("localhost","root","department");
if(!$con)
{
 echo"connection is not done".mysqli_connect_error();
}
else
{
 echo"the connection is done";
 echo"<br>";
 var_dump($con);
 }
mysqli_close($con);
echo"<br>";
$conn = mysqli_connect("localhost","root","");
if(!$conn)
{
 echo"the connection is not done".mysqli_error();	
}
 mysqli_select_d13($conn,"computer");
 echo"database is selected";
 mysqil_close($conn);
?>