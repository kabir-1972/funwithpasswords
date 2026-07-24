<?php
$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];

$id=isset($_POST["id"])?$_POST["id"]:"";
if($id=="") return;

require "dbconnect.php";

$getPasswordConditions="SELECT * FROM `puzzle_$puzzleId` WHERE `conditionTitle`=?";
$passwordData=$conn->execute_query($getPasswordConditions,[$id]);
if($passwordData->num_rows==0) echo "";
else {
    $conditionList=$passwordData->fetch_assoc()["conditionQuery"];
    echo $conditionList;
}
?>