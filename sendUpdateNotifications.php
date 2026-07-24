<?php
require "dbconnect.php";

$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];


if($puzzleId=="")return;
$tableName = "puzzle_{$puzzleId}_followers";
$lookForTableQuery = "SHOW TABLES LIKE '$tableName'";
$lookForTableResult = $conn->query($lookForTableQuery);


if ($lookForTableResult && $lookForTableResult->num_rows==0) return;

$puzzleNameQuery="SELECT `title` FROM `questions` WHERE `postId`=?";
$puzzleNameResult=$conn->execute_query($puzzleNameQuery,[$puzzleId]);
if($puzzleNameResult->num_rows!=0)
$puzzleName=$puzzleNameResult->fetch_assoc()["title"];
else $puzzleName="";

$notificationString="An edit has been made to the puzzle <b>$puzzleName</b>";
$followersListSQL="SELECT `username` FROM $tableName";
$followersList=$conn->execute_query($followersListSQL);

if($followersList->num_rows==0) return;
while($follower=$followersList->fetch_assoc()){
    $followerName=$follower["username"];
    /**
     * Check if the notification is seen or not
     * If not seen do not send the notification of this puzzle edit again 
     */
    $checkForNotified="SELECT `seen` FROM `{$followerName}_notifications` WHERE `notificationString`='$notificationString'";
    $notifiedResult=$conn->query($checkForNotified);
    if($notifiedResult->num_rows>0){
        $notify=$notifiedResult->fetch_assoc()["seen"];
        if($notify=='0') return;
    }
    $insertNotification="INSERT INTO `{$followerName}_notifications` (date, notificationString, type, postId) VALUES (NOW(), ?,?,?)";
    $insertNotificationResult=$conn->execute_query($insertNotification,[$notificationString, 0, $puzzleId]);
}
?>