<?php

error_reporting(E_ALL); 
ini_set('display_errors', 1); 

$id=isset($_POST["id"])?$_POST["id"]:"";
$comment=isset($_POST["comment"])?$_POST["comment"]:"";
$currentDateTime = date("Y-m-d H:i:s");

if($id==""||$comment=="") return;

$comment=urldecode($comment);

require "dbconnect.php";

$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];

$securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
$extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";

if($securityCode==""||$extraSecurityCode=="") {echo -3; return;}

else{
    $getUsernameSql="SELECT `username` FROM `securitycodes` WHERE `securityCode`=? AND `extraSecurityCode`=?";
    $getUsernameResult=$conn->execute_query($getUsernameSql,[$securityCode,$extraSecurityCode]);
    if(!$getUsernameResult||$getUsernameResult->num_rows==0) {echo -3; return;}
    else{
    $username=$getUsernameResult->fetch_assoc()["username"];
    $updateCommentSQL="UPDATE `puzzle_{$puzzleId}_comments` SET `commentString`=?, `edited`=`edited`+1, `commentDate`=? WHERE `username`='$username' AND `id`=$id";
    $updateComment=$conn->execute_query($updateCommentSQL,[$comment,$currentDateTime]);
    
    //make the same change on the commentator's profile
    $updateCommentSQL2="UPDATE `{$username}_comments` SET `date`=? WHERE `postId`=? AND `commentId`=?";
    $updateComment2=$conn->execute_query($updateCommentSQL2,[$currentDateTime,$puzzleId,$id]);
    
    if($updateComment&&$updateComment2) echo '1';
    else echo '0';
}

}

?>