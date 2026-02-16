<?php
error_reporting(~E_NOTICE);
//error_reporting(E_ALL ^ E_DEPRECATED);
$sql="select * from tb_type";
include "connect.php";
$result=mysql_db_query($dbname,$sql);
echo "<UL>";
while ($rs=mysql_fetch_array($result)) {
    $id_type=$rs['id_type'];
    $name_type=$rs['name_type'];
    echo "<LI><A HREF='prd_list.php?id_type=$id_type'>$name_type</A> </LI> ";
}
echo "</UL>";
?>