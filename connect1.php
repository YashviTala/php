<?php
$con=mysqli_connect("localhost","root","","computer");
if(!$con)
{
echo "connection is not done";
echo mysqli_connect_error();
}
else
{
echo"connection is not done";
echo"<br>";
}
$conn = mysqli_connect("localhost","root","","computer");
if(!$conn)
{
  echo "connection is not done";
  echo"<br>";

  if(mysqil_select_db($conn,"computer"))
  {
    echo"database is selected";
  }else
  {
  echo"database selection failed";
  }
}
?>