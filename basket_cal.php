<?php
session_start();
//error_reporting(E_ALL);

// รับค่าจาก form
$prd_del = isset($_POST['prd_del']) ? $_POST['prd_del'] : array();
$prd_num = isset($_POST['prd_num']) ? $_POST['prd_num'] : array();
$calculate = isset($_POST['calculate']);
$complete = isset($_POST['complete']);

// ถ้า session ยังไม่มีสินค้า
if (!isset($_SESSION['sess_id'])) {
    header("Location: basket.php");
    exit();
}

$temp_id = array();
$temp_name = array();
$temp_price = array();
$temp_num = array();

for ($i = 0; $i < count($_SESSION['sess_id']); $i++) {

    // ถ้าไม่ได้ถูกติ๊กให้ลบ
    if (!in_array($_SESSION['sess_id'][$i], $prd_del)) {

        $temp_id[] = $_SESSION['sess_id'][$i];
        $temp_name[] = $_SESSION['sess_name'][$i];
        $temp_price[] = $_SESSION['sess_price'][$i];
        $temp_num[] = isset($prd_num[$i]) ? $prd_num[$i] : 1; // จำนวนใหม่จาก input
    }
}

// อัปเดต session ใหม่
$_SESSION['sess_id'] = $temp_id;
$_SESSION['sess_name'] = $temp_name;
$_SESSION['sess_price'] = $temp_price;
$_SESSION['sess_num'] = $temp_num;

// เช็คว่ากดปุ่มไหน
if ($calculate) {
    header("Location: basket.php");
    exit();
} elseif ($complete) {
    header("Location: prd_order.php");
    exit();
}
?>