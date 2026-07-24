<?php
$conditionElements=isset($_POST["conditionElements"])?$_POST["conditionElements"]:"";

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
    $puzzleAuthorRow=$getPuzzleAuthor->fetch_assoc();
    $puzzleAuthor=$puzzleAuthorRow["userid"];
    if($puzzleAuthor!=$username){echo "-2"; return;}
}

$updateConditionData="UPDATE `puzzle_$puzzleId` SET `conditionQuery`=? WHERE `conditionTitle`='conditionArrangement'";
$updateConditionDataResult=$conn->execute_query($updateConditionData,[$conditionElements]);

if($updateConditionDataResult){
    $updateQuestionData="UPDATE `questions` SET `editDate`=NOW() WHERE `postId`=?";
    $updateQuestionDataResult=$conn->execute_query($updateQuestionData,[$puzzleId]);
}
else echo "0";

?>