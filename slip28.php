<?php
$fp=fopen("stud.dat","r");

$h=array("Roll no " , "name" , "os" , "wt" , "ds" , "python" , "java" , "CN" , "total" , "percentage");

echo "<table border=3>";

foreach($h as $v)
{
echo "<th> $v </th>";
}


while($r=fscanf($fp , "%d%s%d%d%d%d%d%d"))
{
$r[] = $r[2]+$r[3]+$r[4]+$r[5]+$r[6]+$r[7];
$per=$r[8]/210;
$r[]=$per*100;


echo "<tr>";

foreach($r as $v)
{
echo "<td> $v </td>";
}
echo "</tr>";
}

echo "</table>";
fclose($fp);

?>

