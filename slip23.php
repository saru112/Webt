<?php

$a=$_POST['op'];


$arr = array(10,12,16,18,45,67);

if($a==1)
{
echo "<h3> Inserting element into Stack </h3> <br>";

echo "Array before inserting element : <br>";
print_r($arr);

array_push($arr,100);

echo "<br><br>Array after inserting element : <br> ";
print_r($arr);
}


else if($a==2)
{ 
echo "<h3> Deleting element from Stack </h3><br>";

echo "Array before deleting element : <br>";
print_r($arr);

array_pop($arr);

echo "<br><br>Array after deleting element : <br>";
print_r($arr);
}


else if($a==3)
{
echo "<h3>Displaying Content of array </h3><br>";

print_r($arr);
}


else
{
echo "Plzz choose correct input..!";
}
?>


