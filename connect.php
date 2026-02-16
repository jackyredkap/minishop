<meta http-equiv=Content-Type content="text/html; charset=utf-8">
<?php
error_reporting(~E_NOTICE);
error_reporting(E_ALL ^ E_DEPRECATED);
$host="localhost";
$user="root";
$pw="";
$dbname="db_shop";
$c=mysql_connect($host,$user,$pw);
mysql_query("SET NAME utf8",$c);
mysql_query("SET character_set_results=utf8");
mysql_query("SET character_set_client=utf8");
mysql_query("SET character_set_connection=utf8");
if (!$c) {
    echo "<h3>ERROR : ไม่สามารถติดต่อฐานข้อมูลได้</h3>";
    exit();
}
?>