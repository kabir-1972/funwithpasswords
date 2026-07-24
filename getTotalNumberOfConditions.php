<?php
$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];

require "dbconnect.php";
$getTheConditionTitle="SELECT * FROM puzzle_$puzzleId WHERE `conditionTitle`='conditionArrangement'";
$getTitleResult=$conn->execute_query($getTheConditionTitle);
if($getTitleResult->num_rows==0) echo 0;
$conditionTitle=$getTitleResult->fetch_assoc()["conditionQuery"];
$conditionTitle2=explode('|',$conditionTitle);
echo count($conditionTitle2);
?>