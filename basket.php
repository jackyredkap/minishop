<?php
session_start();
//echo "<pre>";
//print_r($_SESSION);
//echo "</pre>";
// ดึงค่าจาก session ถ้ามี
$sess_id    = isset($_SESSION['sess_id']) ? $_SESSION['sess_id'] : array();
$sess_name  = isset($_SESSION['sess_name']) ? $_SESSION['sess_name'] : array();
$sess_price = isset($_SESSION['sess_price']) ? $_SESSION['sess_price'] : array();
$sess_num   = isset($_SESSION['sess_num']) ? $_SESSION['sess_num'] : array();

$total = 0;
?>
<html>
<head>
<meta http-equiv=Content-Type content="text/html; charset=utf-8">
<title>ร้านค้าออนไลน์</title>
</head>

<h2>:: ร้านค้าออนไลน์ ::</h2>

<p>
[ <a href="index.php">หน้าแรก</a> ]
[ <a href="basket.php">ดูตะกร้าสินค้า</a> ]
</p>

<table width="770" border="0">
<tr>

<td width="174" height="200" valign="top" bgcolor="#EAEAEA">
<center><b>ประเภทสินค้า</b></center>
<?php
include "connect.php";
include "type_list.php";
?>
</td>

<td width="580" valign="top">

<?php if (count($sess_id) == 0): ?>

    ยังไม่มีสินค้าอยู่ในตะกร้าครับ <br>

<?php else: ?>

<form method="post" action="basket_cal.php">

<table width="100%" border="1">
<tr bgcolor="#E8E8E8">
    <td width="6%" align="center"><b>ลบ</b></td>
    <td width="60%" align="center"><b>ชื่อสินค้า</b></td>
    <td width="12%" align="center"><b>จำนวน</b></td>
    <td width="10%" align="center"><b>ราคา</b></td>
    <td width="12%" align="center"><b>รวม</b></td>
</tr>

<?php
for ($i = 0; $i < count($sess_id); $i++) {

    $total_unit = $sess_num[$i] * $sess_price[$i];
    $total += $total_unit;
?>
<tr>
    <td align="center">
        <input type="checkbox" name="prd_del[]" value="<?= $sess_id[$i] ?>">
    </td>
    <td><?php echo $sess_name[$i] ?></td>
    <td align="center">
        <input type="text" name="prd_num[]" 
        value="<?php echo $sess_num[$i] ?>" size="4">
    </td>
    <td align="center"><?php echo $sess_price[$i] ?></td>
    <td align="center"><?php echo $total_unit ?></td>
</tr>
<?php } ?>

</table>

<p align="right">
<?= "จำนวนเงินทั้งหมด $total บาท"; ?><br><br>
<input type="submit" name="calculate" value="คำนวณใหม่">
<input type="submit" name="complete" value="สั่งซื้อสินค้า">
</p>

</form>

<?php endif; ?>

</td>
</tr>
</table>

</body>
</html>