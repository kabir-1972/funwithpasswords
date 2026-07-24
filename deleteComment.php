<?php
$id=isset($_POST["id"])?$_POST["id"]:"";
if($id=="") { echo 1; return;}

require "dbconnect.php";

$securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
$extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";

if($securityCode==""||$extraSecurityCode=="") {echo -3; return;}

else{
    $getUsernameSql="SELECT `username` FROM `securitycodes` WHERE `securityCode`=? AND `extraSecurityCode`=?";
    $getUsernameResult=$conn->execute_query($getUsernameSql,[$securityCode,$extraSecurityCode]);
    if(!$getUsernameResult||$getUsernameResult->num_rows==0) {echo -3; return;}
    else
    $username=$getUsernameResult->fetch_assoc()["username"];
}


$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];

$deleteCommentSql="DELETE FROM puzzle_{$puzzleId}_comments WHERE `id`=?";
$deleteData=$conn->execute_query($deleteCommentSql,[$id]);



$deleteCommentFromProfile="DELETE FROM {$username}_comments WHERE `commentId`=?";
$conn->execute_query($deleteCommentFromProfile,[$id]);

if($deleteData) echo 1; 
else echo 0;

?>