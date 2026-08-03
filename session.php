<?php
session_start();
echo session_id();
if(isset($_post['submit']))
{
$_session['username']=$post['username'];
$_session['pwd']=$post['pwd'];	
echo "this is session variable";
print_r($_session);
echo"<br>";
echo"after unset the session value";
unset($_session['username']);
print_r($_session);
session_destroy();
}