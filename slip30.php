<?php

$cname=$_POST['compname'];

$con_string="host=localhost dbname=slip30 port=5432 user=postgres password=nrc";

$con=pg_connect($con_string);

echo "$a <br>";

$q="select * from student,comp,stud_comp where cname='$compname' and rank=1 and stid=sid and cid=compid;";

$rs=pg_query($con,$q) or die("Cannot execute Query");

while($row=pg_fetch_row($rs))
{
echo "$row[0] $row[1] $row[2]<br><br>";
}

pg_close();
?>

