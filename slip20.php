<?php

$a=$_POST['op'];

$arr=array("arya"=>1012 , "john"=>1016 , "tyrian"=>1018 , "lucifer"=>1045 , "hatoda"=>1067);

if($a==1)
{
echo "<br><h3>Spliting array into Chunks </h3><br>";

echo "Before Spliting : <br>";
print_r($arr);

$arr1 = array_chunk($arr,2,true);

echo "<br><br>After Spliting : <br>";
print_r($arr1);
}

else if($a==2)
{
echo "<h3>Sorting the array by values without changing the keys</h3><br> ";

echo "Before Sorting :<br>";
print_r($arr);

echo"<br><br>After sorting in ascending order : <br>";
asort($arr);
print_r($arr);

echo"<br><br>After Sorting in descending order : <br>";
arsort($arr);
print_r($arr);
}

else if($a==3)
{
echo "<h3>Filtering the even elements from an array </h3><br>";

function isEven($v)
{
if($v%2!=0)
{
return $v;
}
}


echo "Before Filtering : <br>";
print_r($arr);

echo"<br><br>After filtering <br>";
print_r(array_filter($arr,'isEven'));
}

else
{
echo "Plzz choose an option..1";
}
?>


