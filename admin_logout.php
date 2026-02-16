<?php
session_start();
error_reporting(~E_NOTICE);
unset( $_SESSION['sess_adminid']);
session_destroy();
header('Location: admin.php');
?>