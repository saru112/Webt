<?php

$c=pg_connect("host=192.168.100.252 dbname=tydb3 user=ty3");

if(!$c)
echo 'not connected';

else
echo "done \n";

$e=$_GET['t1'];

$q=pg_query("update comm set status ='working' where cno in (select cno from e_c where eno in (select eno from event where title='0'));");

if(!$q)
echo "not updated";

else
echo "\n updated!";

?>
