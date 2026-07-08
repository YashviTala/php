<?php
function name()
{
echo $name="xyz";
}
name();

echo"<br>";
function xyz($name)
{
  echo $name;	
}
xyz("neha");

echo"<br>";
function add($num)	
{
echo $num=$num+11;	
}
$x=6;
add1($x);
echo $x;

echo"<br>";

function add1(&$num)
{
echo $num=$num+10;
}
$x=5;
add1($x);
echo $x;

echo "<br>";

function sum($x,$y)
{
$z=$x+$y;
return $z;
}
echo sum(10,20);

echo"<br>";

function add2($x,$y,$z=10)	
{
echo $x+$y+$z;	
}
add2(1,2,3);
echo"<br>";
add2(1,2);
echo"<br>";

function one($name)
{
  echo $name;	
}
function two()
{
  echo "this is one";
  echo"<br>";
  one("this is one");	
}

echo"<br>";

function yashvi($name)
{
echo $name;	
}
$g="yashvi";
$g("tala");
?>