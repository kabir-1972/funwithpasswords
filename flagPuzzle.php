<?php
require "dbconnect.php";

$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];

$currentDateTime = date("Y-m-d H:i:s");  

$securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
$extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";

if($securityCode==""||$extraSecurityCode=="") {echo -3; return;}

//Check if the previous flag has been resolved....
$getUsernameSql="SELECT `username` FROM `securitycodes` WHERE `securityCode`=? AND `extraSecurityCode`=?";

    $getUsernameResult=$conn->execute_query($getUsernameSql,[$securityCode,$extraSecurityCode]);
    if(!$getUsernameResult||$getUsernameResult->num_rows==0) {echo -3; return;}
    else{
    $username=$getUsernameResult->fetch_assoc()["username"];
    $checkFlaggedSQL="SELECT `flagChecked` FROM `flagged_post` WHERE `postId`=? AND `flagger`=?";
    $checkFlaggedData=$conn->execute_query($checkFlaggedSQL,[$puzzleId,$username]);
    if(!$checkFlaggedData) {echo 0; return;}
    if($checkFlaggedData->num_rows!=0){
        if($checkFlaggedData->fetch_assoc()["flagChecked"]=='0')
            echo -1; return;
    }

    $flagPuzzleSQL="INSERT INTO flagged_post (`postId`,`flagDate`,`flagger`) VALUES (?,$currentDateTime)";
    $flagPuzzleResult=$conn->execute_query($flagPuzzleSQL,[$username,$puzzleId]);
    if(!$flagPuzzleResult) echo 0;
    else echo 1;
}
?>