<?php
session_start();
error_reporting(~E_NOTICE);
if ($_SESSION['sess_adminid'] == "admin") {
    header("Location: admin.php"); exit();
}
?>
<HTML>
    <meta http-equiv=Content-Type content="text/html; charset=utf-8">
    <HEAD><TITLE>ร้านค้าออนไลน์ สำหรับผู้ดูแลระบบ</TITLE></HEAD>
    <BODY>
        <?php include "admin_menu.php"; ?>
        <BR>
        <H3>ยินดีต้อนรับผู้ดูแลระบบร้านสินค้าออนไลน์</H3>
    </BODY>
</HTML>