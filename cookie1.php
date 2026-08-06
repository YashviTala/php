<form action="cookie1.php" method="post">
    <input type="text" name="name" placeholder="Name">
    <input type="text" name="uni" placeholder="University">
    <input type="text" name="city" placeholder="City">
    <input type="submit" name="submit" value="Submit Data">
</form>

<?php
if(isset($_POST['submit']))
{
   
    setcookie("student[name]", $_POST['name'], time()+3600);
    setcookie("student[uni]", $_POST['uni'], time()+3600);
    setcookie("student[city]", $_POST['city'], time()+3600);
    
    echo "<br>";
    echo "cookie values are set";
    echo "<br>";
    echo "refresh the page to show cookie values";
}


if(isset($_COOKIE['student']))
{
    foreach($_COOKIE['student'] as $key => $value)
    {
       
        echo $key . " : " . $value . "<br>";
    }
}
?>

