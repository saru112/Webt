<?php

$f1=$_POST['file1'];
$f2=$_POST['file2'];

if(!file_exists($f1))
{
die("<br>$f1 does not exist<br>");
}

if(!file_exists($f2))
{
die("<br>$f2 does not exist<br>");
}

$fp1=fopen($f1,'r') or die("unable to open first file");
$fp2=fopen($f2,'r+') or die("unable to open second file");

$data=fread($fp1,filesize($f1));

fwrite($fp2 , $data);

fclose($fp1);
fclose($fp2);

echo "<h2> Contents of first file is appended to second file</h2>";
?>


