<form action="" method="post">
  id:  <input type="text" name="id" >
  name:  <input type="text" name="name" >
  dept:  <input type="text" name="dept" >
  mob:  <input type="text" name="mob" >
  dob:  <input type="text" name="dob">
    <input type="submit" name="submit" value="Submit">
</form>

<?php
$tea = mysqli_connect("localhost", "root", "", "university");

if (!$tea) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {
   
    $id   = $_POST['id'];
    $name = $_POST['name'];
    $dept = $_POST['dept'];
    $mob  = $_POST['mob'];
    $dob  = $_POST['dob'];
        
    $qry = "INSERT INTO students(id, name, dept, mob, dob) VALUES ('$id', '$name', '$dept', '$mob', '$dob')";
    
    if (mysqli_query($tea, $qry)) {
        echo "Data inserted successfully!";
    } else {
        echo "Error: " . mysqli_error($tea);
    }
}
?>
