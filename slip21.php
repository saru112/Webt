<?php

$arr=array(67,68,88,67,90,62,66,59,77,79,73,64,82,73,65);

$sum=array_sum($arr);
$avg=$sum/15;
echo "<h3>Average temprature : $avg</h3><br>";

rsort($arr);

$arr1=array_splice($arr,0,5);

echo "Five Warmest temprature : ";

foreach($arr1 as $v)
{ 
echo "$v     ";
}

?>

