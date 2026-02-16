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

    $id_prd=$rs['id_prd'];
    $code=sprintf("%05d",$id_prd);
    $name_prd=$rs['name_prd'];
    $detail_prd=$rs['detail_prd'];
    $ref_id_type=$rs['ref_id_type'];
    $price_prd=$rs['price_prd'];
    $photo_prd=$rs['photo_prd'];

    //////// รอเขียนโค้ด
    /*$id_type=$rs['id_type'];
    $name_type=$rs['name_type'];*/
    ////////
    ?>
<HTML>
    <HEAD>
    <meta http-equiv=Content-Type content="text/html; charset=utf-8">    
    <TITLE>ร้านค้าออนไลน์ สำหรับผู้ดูแลระบบ</TITLE>
   </HEAD>
    <BODY>
        <?php include "admin_menu.php"; ?>
        <FORM NAME="form1" METHOD="post" ACTION="admin_type_edit2.php" METHOD="POST"
        ENCTYPE="multipart/form-data">
        <P><B>แก้ไขสินค้า</B></P>
        <TABLE WIDTH="430" BORDER="0" CELLSPACING="1"
        CELLPADDING="0">
<TR>
    <TD>รหัสสินค้า</TD>
    <TD><?=$code?></TD>
</TR>
<TR>
    <TD width="101">ชื่อสินค้า</TD>
    <TD><INPUT TYPE="text" NAME="name" SIZE="40" VALUE="<?=$name_prd?>">*</TD>
</TR>
<TR>
    <TD>แก้ไขประเภทสินค้า</TD>
    <TD>
        <SELECT NAME="ref_id_type">
        <?php
            $sql="select * from tb_type" ;
            $result=mysql_db_query($dbname,$sql);
            while($rs=mysql_fetch_array($result)) {
            $id_type=$rs['id_type'];    
            $name_type=$rs['name_type'];
            if ($ref_id_type==$id_type) {
                echo "<OPTION VALUE='$id_type' SELECTED>
                $name_type</OPTION>";
            } else {
                echo "<OPTION VALUE='$id_type' >$name_type</OPTION>";
            }
        }
?>
</SELECT></TD>
</TR>
    <TD>รายละเอียด</TD>
    <TD><INPUT TYPE="text" NAME="price" SIZE="10"
    VALUE="<?=$price_prd?>"> บาท * </TD>
</TR>
<TR>
        <TD>รูปภาพ</TD>
        <TD>
            <?php
             if ($photo_prd<>"") {
                echo "<INPUT TYPE='checkbox' NAME='chkdel'
                VALUE='1'> ลบรูปภาพ <BR>";
                echo "<A HREF='photo/$photo_prd' TARGET
                ='_blank'>แสดงรูปภาพ</A>";
             } else {
                echo "<INPUT TYPE='file' NAME='fileupload' >";
                echo "<INPUT TYPE='hidden' name='MAX_FILE_SIZE'
                value='100000'>";
             }
?>
</TD>
</TR>
<TR>
        <TD>&nbsp</TD>
        <TD>
            <INPUT TYPE="submit" NAME="Submit" VALUE="Submit">
            <INPUT TYPE="reset" NAME="Submit2" VALUE="Reset">
            <INPUT NAME="id_edit" TYPE="hidden" VALUE="<?=$id_edit?>">
            <INPUT NAME="photo_del" TYPE="hidden" VALUE="<?=$photo_prd?>">
</TD>
</TR>
</TABLE>
</FORM>
</BODY>
</HTML>
              <!--
                <INPUT TYPE="text" NAME="name" VALUE="<?=$name_type?>">
                <INPUT TYPE="submit" NAME="Submit" VALUE="Submit">
                <INPUT NAME="id_edit" TYPE="hidden" VALUE="<?=$id_edit?>">
                -->
                
</FORM>
</BODY>
</HTML>