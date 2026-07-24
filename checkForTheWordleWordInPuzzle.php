<?php

$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];

$word=isset($_POST["word"])?$_POST["word"]:"";
$word=strtolower($word);

$conditionTitle=isset($_POST["conditionTitle"])?$_POST["conditionTitle"]:"";

if($word==""||$conditionTitle=="") return;

require "dbconnect.php";

$selectWordleWordSQL="SELECT `conditionQuery` FROM puzzle_$puzzleId WHERE `conditionTitle`=?";
$wordleData=$conn->execute_query($selectWordleWordSQL,[$conditionTitle]);
if($wordleData->num_rows==0) return '';
$wordle=$wordleData->fetch_assoc()["conditionQuery"];

$selectedWord=explode('`',$wordle);
$selectedWord=$selectedWord[3];

$array=[];
for($i=0;$i<strlen($selectedWord);$i++){
    if($selectedWord[$i]==$word[$i])    array_push($array,1);
    else if(str_contains($selectedWord,$word[$i]))  array_push($array,0);
    else array_push($array,-1);
}

$joinedArray = implode(', ', $array);
echo $joinedArray;
?>