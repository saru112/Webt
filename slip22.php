<?php
$a=$_POST['op'];

$arr=array(10,12,16,18,45,67);

if($a==1)
{
echo "<h3>Inserting element into Queue </h3><br";

echo "Array before inserting element : <br>";
print_r($arr);

array_unshift($arr,100);

echo "<br><br>Array after inserting element : <br>";
print_r($arr);
}
												

else if($a==2)
{
echo "<h3>Deleting element from Queue </h3><br>";

echo "Array before deleting element : <br>";
print_r($arr);

array_shift($arr);

echo "<br><br>Array after deleting element : <br>";
print_r($arr);
}
else if($a==3)
{
echo "<h3>Displaying content of Queue </h3><br>";
print_r($arr);
}

else
{
echo "Plzz choose correct option...!";
}

?>

