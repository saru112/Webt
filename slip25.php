<?php
$f1=$_POST['file'];
$op=$_POST['op'];



if(!file_exists($f1))
{
die("$f1 does not exist..<br>");
}

$fp1=fopen($f1,'r');

if($op==1)
{
echo "FILE TYPE : ";
echo filetype($f1);
}

else if($op==2)
{
$mtime=filemtime($f1);
echo "LAST MODIFICATION TIME : $mtime";
echo "<br><br>Content last changed ".date("F d Y H:i:s" , filemtime($f1));
}

else if($op==3)
{
$size=filesize($f1);
echo "SIZE OF FILE IS : $size <br>";
}

else if($op==4)
{
unlink($f1);
echo "File deleted successfully";
}
fclose($fp1);

?>

