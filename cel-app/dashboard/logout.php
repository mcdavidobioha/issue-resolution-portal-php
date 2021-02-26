<?php
session_start();
include("../../cel-plugins/library/config/database.php");
$_SESSION['stlogin']=="";
date_default_timezone_set('Africa/Lagos');
$ldate=date( 'd-m-Y h:i:s A', time () );
$loffstatus = "success";
mysqli_query($link,"UPDATE irp92_accountlog  SET logoff_time = '$ldate', logoff_status = '$loffstatus' WHERE user = '".$_SESSION['stlogin']."'  ORDER BY id DESC LIMIT 1");
session_unset();
session_destroy();
header('location:login.php');
?>

