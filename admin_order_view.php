<?php
session_start();
error_reporting(~E_NOTICE);

// ตรวจสอบ id_order
if (!isset($_GET['id_order'])) {
    echo "ไม่พบรหัสใบสั่งซื้อ";
    exit();
}

// ป้องกัน SQL Injection เบื้องต้น
$id_order = (int)$_GET['id_order'];

include "connect.php";

// =====================
// ดึงข้อมูลใบสั่งซื้อ
// =====================
$sql = "SELECT * FROM tb_order WHERE id_order='$id_order'";
$result = mysql_db_query($dbname, $sql) or die(mysql_error());

$rs = mysql_fetch_array($result);

if (!$rs) {
    echo "ไม่พบข้อมูลใบสั่งซื้อ";
    exit();
}

$code_order    = sprintf("%05d", $rs['id_order']);
$name_order    = $rs['name_order'];
$email_order   = $rs['email_order'];
$tel_order     = $rs['tel_order'];
$address_order = $rs['address_order'];
$date_order    = $rs['date_order'];
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>ร้านค้าออนไลน์ สำหรับผู้ดูแลระบบ</title>
</head>

<body>

<h3>ใบสั่งซื้อสินค้า</h3>

<table width="400" border="0" cellspacing="1" cellpadding="0">
<tr>
    <td width="120">รหัส :</td>
    <td><?php echo $code_order; ?></td>
</tr>
<tr>
    <td>ชื่อ-สกุล :</td>
    <td><?php echo $name_order; ?></td>
</tr>
<tr>
    <td>อีเมล :</td>
    <td><?php echo $email_order; ?></td>
</tr>
<tr>
    <td>เบอร์ติดต่อ :</td>
    <td><?php echo $tel_order; ?></td>
</tr>
<tr>
    <td>ที่อยู่ :</td>
    <td><?php echo $address_order; ?></td>
</tr>
<tr>
    <td>สั่งซื้อเมื่อ :</td>
    <td><?php echo $date_order; ?></td>
</tr>
</table>

<br>

<!-- ===================== -->
<!-- ตารางรายการสินค้า -->
<!-- ===================== -->

<table width="600" border="1">
<tr bgcolor="#E8E8E8">
    <td width="8%" align="center"><b>รหัสสินค้า</b></td>
    <td width="60%" align="center"><b>ชื่อสินค้า</b></td>
    <td width="10%" align="center"><b>จำนวน</b></td>
    <td width="10%" align="center"><b>ราคา</b></td>
    <td width="12%" align="center"><b>รวม</b></td>
</tr>

<?php
$total = 0;

$sql = "SELECT ref_id_prd,name_prd,number,price
        FROM tb_product,tb_order_detail
        WHERE id_prd = ref_id_prd and
        ref_id_order='$id_order' ";

$result = mysql_db_query($dbname, $sql) or die(mysql_error());

if (mysql_num_rows($result) == 0) {

    echo "<tr>
            <td colspan='5' align='center'>ไม่มีรายการสินค้า</td>
          </tr>";

} else {

    while ($rs = mysql_fetch_array($result)) {

        //$ref_id_prd=$rs['ref_id_prd'];
        $code = sprintf("%05d",$rs['ref_id_prd']);
        $name_prd   = $rs['name_prd'];
        $number     = $rs['number'];
        $price      = $rs['price'];
        $total_unit = $number * $price;

        $total += $total_unit;

        echo "
        <tr>
            <td align='center'>$code</td>
            <td>$name_prd</td>
            <td align='center'>$number</td>
            <td align='center'>$price</td>
            <td align='center'>$total_unit</td>
        </tr>";
    }
}
?>

</table>

<br>
<b>จำนวนเงินทั้งหมด <?php echo $total; ?> บาท</b>

</body>
</html>

<?php
mysql_close();
?>