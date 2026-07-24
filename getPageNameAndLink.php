<?php

$secCode=isset($_POST["secCode"])?$_POST["secCode"]:"";
$exSecCode=isset($_POST["exSecCode"])?$_POST["exSecCode"]:"";

if($secCode==""||$exSecCode=="") return;
require "dbconnect.php";

$sqlconnect="SELECT * FROM securitycodes WHERE `securityCode`=? AND `extraSecurityCode`=? LIMIT 1";
$result=$conn->execute_query($sqlconnect,[$secCode,$exSecCode]);

if ($result->num_rows >0) {
    $username=$result->fetch_assoc()["username"];
    $userid=substr($username,4);
    echo $userid.'/'.$username.'.php';    
}

?>