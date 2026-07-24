<?php

$userid=basename(__DIR__);
$username='user'.$userid;

$parent=dirname(dirname(getcwd()));
require $parent."/dbconnect.php";

$getPageNameSQL="SELECT `pageName` FROM `user_additionaldata` WHERE `username`=?";
$pageNameSQL=$conn->execute_query($getPageNameSQL,[$username]);
if($pageNameSQL->num_rows==0) {
    header("Location: account");
    exit();
};
$pageName=$pageNameSQL->fetch_assoc()["pageName"];
header("Location: /users/" . basename(__DIR__) . "/$pageName");
exit;
?>