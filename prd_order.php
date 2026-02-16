<?php
session_start();
error_reporting(E_ALL);

$sess_id = isset($_SESSION['sess_id']) ? $_SESSION['sess_id'] : array();
$sess_name = isset($_SESSION['sess_name']) ? $_SESSION['sess_name'] : array();
$sess_price = isset($_SESSION['sess_price']) ? $_SESSION['sess_price'] : array();
$sess_num = isset($_SESSION['sess_num']) ? $_SESSION['sess_num'] : array();
$total = 0;
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>ร้านค้าออนไลน์</title>
</head>
<body>

<h2>:: ร้านค้าออนไลน์ ::</h2>

<p>
[ <a href="index.php">หน้าแรก</a> ]
[ <a href="basket.php">ดูตะกร้าสินค้า</a> ]
</p>

<?php if (count($sess_id) == 0): ?>

ยังไม่มีสินค้าอยู่ในตะกร้าครับ <br>

<?php else: ?>

<form method="post" action="prd_order2.php">

<h3>ใบสั่งซื้อสินค้า</h3>

<table width="410" border="0">
<tr>
<td width="101">ชื่อ-สกุล :</td>
<td><input type="text" name="name" size="40" required></td>
</tr>
<TR>
<TD>อีเมล :</TD>
<TD><INPUT TYPE="text" NAME="email">* </TD>
</TR>
<TR>
<TD>เบอร์ติดต่อ :</TD>
<TD><INPUT TYPE="text" NAME="tel">* </TD>
</TR>
<tr>
<td>ที่อยู่</td>
<td><textarea name="address" cols="40" rows="4" required></textarea></td>
</tr>
</table>
<br>

<table width="600" border="1">
<tr bgcolor="#E8E8E8">
<td><center><b>รหัสสินค้า</b></center></td>
<td><center><b>ชื่อสินค้า</b></center></td>
<td><center><b>จำนวน</b></center></td>
<td><center><b>ราคา</b></center></td>
<td><center><b>รวม</b></center></td>
</tr>

<?php
for ($i=0; $i<count($sess_id); $i++) {

    $total_unit = $sess_num[$i] * $sess_price[$i];
    $total += $total_unit;
    $code = sprintf("%05d", $sess_id[$i]);

    echo "
    <tr>
        <td>$code</td>
        <td>{$sess_name[$i]}</td>
        <td><center>{$sess_num[$i]}</center></td>
        <td><center>{$sess_price[$i]}</center></td>
        <td><center>$total_unit</center></td>
    </tr>
    ";
}
?>

</table>
<br>

<?php echo "จำนวนเงินทั้งหมด $total บาท"; ?>
<br><br>

<input type="hidden" name="total_order" value="<?php echo $total; ?>">

<input type="submit" value="Submit">
<input type="reset" value="Reset">

</form>

<?php endif; ?>

</body>
</html>