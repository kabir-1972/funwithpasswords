<?php

require "checkCompletedAchievements.php";
$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];

$securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
$extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";

if($securityCode==""||$extraSecurityCode=="") {echo -3; return;}

require "dbconnect.php";

$getUsernameSQL="SELECT `username` FROM securitycodes WHERE `securityCode`=? AND `extraSecurityCode`=?";
$getUsername=$conn->execute_query($getUsernameSQL,[$securityCode,$extraSecurityCode]);

if($getUsername->num_rows==0) {echo -3; return;}
else $username=$getUsername->fetch_assoc()["username"];

$savePuzzleSQL="SELECT * FROM {$username}_posts WHERE `postId`=? AND `postState`=-2";
$savePuzzle=$conn->execute_query($savePuzzleSQL,[$puzzleId]);

if($savePuzzle->num_rows==0){
    $insertSaveData="INSERT INTO {$username}_posts (`postId`,`postDate`,`postState`) VALUES(?,NOW(),-2)";
    $insertSave=$conn->execute_query($insertSaveData,[$puzzleId]);
    if($insertSave) echo "1";
    saveAndSafe();
}
else{
    $deleteSaveData="DELETE FROM {$username}_posts WHERE `postId` = ? AND `postState` = -2";
    $deleteSave=$conn->execute_query($deleteSaveData,[$puzzleId]);
    if($deleteSave) echo "-1";
    saveAndSafe();
}
?>