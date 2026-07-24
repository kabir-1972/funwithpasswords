<?php
$username=isset($_POST["username"])?$_POST["username"]:"";
if($username=="") return;

require "dbconnect.php";

$getCodesSQL="SELECT * FROM securitycodes WHERE `username`=?";
$getCodes=$conn->execute_query($getCodesSQL,[$username]);

if($getCodes->num_rows==0) return;
else {
    $getCodesRow=$getCodes->fetch_assoc();
    echo $getCodesRow["securityCode"].'|'.$getCodesRow["extraSecurityCode"];
}

?>