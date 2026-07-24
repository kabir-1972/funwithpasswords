<?php
$email=isset($_POST["email"])?$_POST["email"]:"";
if($email=="") return;

$email=urldecode($email);

require "dbconnect.php";

$checkForPreviousUseOfEmail="SELECT * FROM `user_data` WHERE `email`=? LIMIT 1";
$check=$conn->execute_query($checkForPreviousUseOfEmail,[$email]);
if($check->num_rows==1) echo "0";
else echo "1";

?>