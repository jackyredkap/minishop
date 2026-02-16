<?php
session_start();
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    echo "<h3>ไม่สามารถเข้าหน้านี้โดยตรงได้</h3>";
    exit();
}

$name = $_POST['name'];
$email = $_POST['email'];
$tel = $_POST['tel'];
$address = $_POST['address'];
$total_order = $_POST['total_order'];

if ($name == "" || $address == "") {
    echo "<h3>กรุณากรอกข้อมูลให้ครบ</h3>";
    exit();
}

if (!isset($_SESSION['sess_id']) || count($_SESSION['sess_id']) == 0) {
    echo "<h3>ไม่มีรายการสินค้าในตะกร้า</h3>";
    exit();
}

$datenow = date("Y-m-d");

mysql_select_db($dbname,$c);

/* ✅ บันทึก tb_order แบบระบุชื่อคอลัมน์ */
$sql = "INSERT INTO tb_order 
(name_order,email_order,tel_order,address_order,total_order,date_order)
VALUES 
('$name','$email','$tel','$address','$total_order','$datenow')";

$result = mysql_query($sql,$c);

if (!$result) {
    die("Insert tb_order ผิดพลาด: " . mysql_error());
}

/* ✅ ใช้ mysql_insert_id() */
$order_id = mysql_insert_id();

/* บันทึก tb_order_detail */
$sess_id = $_SESSION['sess_id'];
$sess_num = $_SESSION['sess_num'];
$sess_price = $_SESSION['sess_price'];

for ($i=0; $i<count($sess_id); $i++) {

    $sql2 = "INSERT INTO tb_order_detail
    (ref_id_order, ref_id_prd, number, price)
    VALUES
    ('$order_id',
     '".$sess_id[$i]."',
     '".$sess_num[$i]."',
     '".$sess_price[$i]."')";

    $result2 = mysql_query($sql2,$c);

    if (!$result2) {
        die("Insert detail ผิดพลาด: " . mysql_error());
    }
}

/* ล้าง session */
unset($_SESSION['sess_id']);
unset($_SESSION['sess_name']);
unset($_SESSION['sess_price']);
unset($_SESSION['sess_num']);

echo "<h3>บันทึกรายการสั่งซื้อเรียบร้อยแล้ว</h3>";

mysql_close($c);
?>