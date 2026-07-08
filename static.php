<?php
function counter()
{
static $count=0;
$count++;
echo $count;	
}
counter();echo"<br>";

counter();echo"<br>";

counter();

?>