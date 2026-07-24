<?php

$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];

require "dbconnect.php";

$deletePuzzleSQL="UPDATE `questions` SET `deleted`=0 WHERE `postId`=?";
$delete=$conn->execute_query($deletePuzzleSQL,[$puzzleId]);
if($delete) echo "1";
else echo "0";
?>