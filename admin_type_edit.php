<?php
session_start();
error_reporting(~E_NOTICE);
if ($_SESSION['sess_adminid'] == "admin") {
    header("Location: admin.php"); exit();
}
    $id_edit=$_GET["id_edit"];
    
    include "connect.php";
    $sql="select * from tb_product where id_prd='$id_edit' ";
    $result=mysql_db_query($dbname,$sql);
    $rs=mysql_fetch_array($result);

    $id_type=$rs['id_type'];
    $name_type=$rs['name_type'];
    ?>
<HTML>
    <HEAD>
    <meta http-equiv=Content-Type content="text/html; charset=utf-8">    
    <TITLE>ร้านค้าออนไลน์ สำหรับผู้ดูแลระบบ</TITLE>
   </HEAD>
    <BODY>
        <?php include "admin_menu.php"; ?>
        <FORM NAME="form1" METHOD="post" ACTION="admin_type_edit2.php" METHOD="POST">
    แก้ไขประเภทสินค้า

                <INPUT TYPE="text" NAME="name" VALUE="<?=$name_type?>">
                <INPUT TYPE="submit" NAME="Submit" VALUE="Submit">
                <INPUT NAME="id_edit" TYPE="hidden" VALUE="<?=$id_edit?>">

                
</FORM>
</BODY>
</HTML>