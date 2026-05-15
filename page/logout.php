<?php 
session_start();

session_unset();
session_destroy();

header ("Location: /ojt_dtr/page/login/login.php");
exit;
?>