<?php
session_start();
error_reporting(E_ALL);

$id_prd = $_GET['id_prd'];

if(!isset($_SESSION['sess_id'])){
    $_SESSION['sess_id'] = array();
    $_SESSION['sess_name'] = array();
    $_SESSION['sess_price'] = array();
    $_SESSION['sess_num'] = array();
}

if(count($_SESSION['sess_id']) == 0 || !in_array($id_prd, $_SESSION['sess_id'])){

    include "connect.php";

    $sql="select * from tb_product where id_prd='$id_prd' ";
    $result=mysql_db_query($dbname,$sql);
    $rs=mysql_fetch_array($result);
    $_SESSION['sess_id'][] = $rs['id_prd'];
    $_SESSION['sess_name'][] = $rs['name_prd'];
    $_SESSION['sess_price'][] = $rs['price_prd'];
    $_SESSION['sess_num'][] = 1;
}

header("Location: basket.php");
exit();
?>