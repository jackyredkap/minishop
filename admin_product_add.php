<?php
session_start();
error_reporting(~E_NOTICE);
if ($_SESSION['sess_adminid'] == "admin") {
    header("Location: admin.php"); exit();
}
?>
<HTML>
    <HEAD>
        <meta http-equiv=Content-Type content="text/html; charset=utf-8">
        <TITLE>ร้านค้าออนไลน์ สำหรับผู้ดูแลระบบ</TITLE
    ></HEAD>
    <BODY>
        <?php include "admin_menu.php"; ?>
        <FORM ACTION="admin_product_add2.php" METHOD="post" ENCTYPE="multipart/form-data">
            <P><B>เพิ่มสินค้า</B></P>
        <TABLE WIDTH="450" BORDER="0" CELLSPACING="1" CELLPADDING="0">
            <TR>
                <TD WIDTH="101">ชื่อสินค้า</TD>
                <TD><INPUT TYPE="text" NAME="name" SIZE="40">*</TD>
</TR>
<TR>
    <TD>ประเภทสินค้า</TD>
    <TD>
        <SELECT NAME="ref_id_type">
            <OPTION VALUE="0">เลือกประเภทสินค้า</OPTION>
            <?php
            include "connect.php";
            $sql="select * from tb_type";
            $result=mysql_db_query($dbname,$sql);
            while($rs=mysql_fetch_array($result)) {
                $id_type=$rs['id_type'];
                $name_type=$rs['name_type'];
                echo "<OPTION VALUE='$id_type'>$name_type</OPTION>";
            }
        ?>
        </SELECT> *</TD>
</TR>
<TR>
    <TD>รายละเอียด</TD>
    <TD><TEXTAREA NAME="detail" COLS="40" ROWS="4"></TEXTAREA> * </TD>
</TR>
<TR>
    <TD>ราคา</TD>
    <TD><INPUT TYPE="text" NAME="price" SIZE="10"> บาท * </TD>
</TR>
<TR>
    <TD>รูปภาพ</TD>
    <TD><INPUT TYPE="file" NAME="fileupload">
     <INPUT TYPE="hidden" NAME="MAX_FILE_SIZE" VALUE="100000"></TD>
</TR>
<TR>
    <TD>&nbsp;</TD>
    <TD><INPUT TYPE="submit" NAME="Submit" VALUE="Submit">
        <INPUT TYPE="reset" NAME="Submit2" VALUE="Reset"></TD>
</TR>
</TABLE>
</FORM>
</BODY>
</HTML>