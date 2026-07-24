<?php

$secCode=generateRandomString();
$exSecCode=generateRandomString();
$name=isset($_POST["secUsername"])?$_POST["secUsername"]:"";

if($name=="") return;
require "dbconnect.php";

$sqlconnect="SELECT * FROM securitycodes WHERE username= ?";
$result2=$conn->execute_query($sqlconnect,[$name]);

if ($result2->num_rows === 0) {
    $sqlInsert="INSERT INTO securitycodes (securityCode, extraSecurityCode, username) VALUES (?,?,?)";
    $result3=$conn->execute_query($sqlInsert,[$secCode,$exSecCode,$name]);
    if($result3) {
    echo "$secCode|$exSecCode";
    return;
    }
}
else{
    $sqlUpdate="UPDATE securitycodes SET securityCode=?, extraSecurityCode=? WHERE username=?";
    $result3=$conn->execute_query($sqlUpdate,[$secCode,$exSecCode,$name]);
    if($result3) {
    echo "$secCode|$exSecCode";
    return;
    }
}

function generateRandomString($length = 25) {
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $randomString = '';
    $charactersLength = strlen($characters);
    
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

?>