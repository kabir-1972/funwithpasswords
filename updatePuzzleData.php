<?php
$conditionElement=isset($_POST["conditionElement"])?$_POST["conditionElement"]:"";
$cookieDataList=isset($_POST["cookieDataList"])?$_POST["cookieDataList"]:"";

if($conditionElement==""||$cookieDataList=="") return;

require "dbconnect.php";


if($conditionElements=="") {
    echo "-2";
    return;
}
$securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
$extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";

if($securityCode==""||$extraSecurityCode=="") {echo "-1"; return;}

require "dbconnect.php";

$getUsername="SELECT `username` FROM securityCodes WHERE `securityCode`=? AND `extraSecurityCode`=?";
$usernameResult=$conn->execute_query($getUsername,[$securityCode,$extraSecurityCode]);
if($usernameResult->num_rows==0) {echo "-1"; return;}
$username=$usernameResult->fetch_assoc()["username"];

$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];

$getPuzzleAuthorNameSQL="SELECT `userid` FROM `questions` WHERE `postId`=?";
$getPuzzleAuthor=$conn->execute_query($getPuzzleAuthorNameSQL,[$puzzleId]);
if($getPuzzleAuthor->num_rows==0) {echo "-1"; return;}
else {
    $getConditionElementSQL="SELECT * FROM puzzle_$puzzleId WHERE `conditionTitle`=?";
    $getConditionElement=$conn->execute_query($getConditionElement,[$conditionElement]);
    if($getConditionElement->num_rows==0) {echo "-3"; return;}
    $updateConditionElementSQL="UPDATE puzzle_$puzzleId SET `conditionQuery`=? WHERE `conditionTitle`=?";
    $updateConditionElement=$conn->execute_query($updateConditionElementSQL,[$cookieDataList,$conditionElement]);
    if(!$updateConditionElement) echo "-3";
    else echo "1";
}
?>