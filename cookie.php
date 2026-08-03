<?php
setcookie("username","atmiya",time()+3600);
if(isset($_cookie['username']))
{
echo "cookies is set for".$_cookie['username'];
}
else
{
echo"cookies is not set";
}
?>