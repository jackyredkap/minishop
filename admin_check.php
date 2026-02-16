<meta http-equiv=Content-Type content="text/html; charset=utf-8">
<?php
session_start();
error_reporting(~E_NOTICE);
$user=$_POST["user"];
$pass=$_POST["pass"];
if ($user=="admin" and $pass=="1234") {
    //session_register("sess_adminid");
    $_SESSION['sess_adminid'] == '1234';
   // $sess_adminid=session_id();
    header("Location: admin_home.php");
} else {
    echo "<H3>ERROR : Username หรือ Password ไม่ถูกต้อง</H3>";
}
?>