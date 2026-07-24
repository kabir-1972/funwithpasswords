<?php
$imageNumber=isset($_POST["imageNumber"])?$_POST["imageNumber"]:"";
$imageType=isset($_POST["imageType"])?$_POST["imageType"]:"";

if($imageNumber==""||$imageType=="") return;


$puzzleId=$_SERVER['HTTP_REFERER'];
$puzzleId=explode('/',$puzzleId);
$puzzleId=$puzzleId[count($puzzleId)-2];

$directory = __DIR__."/puzzleImages/".$puzzleId;
$files = scandir($directory);
$myfiles = array_diff($files, array('.', '..'));
$files=array_values($myfiles);
$selectedFiles=[];

for($i=0;$i<count($files);$i++){
    if(str_starts_with($files[$i],$imageType.$imageNumber))
    array_push($selectedFiles,$puzzleId.'/'.$files[$i]);
}
$selectedFiles=implode(',',$selectedFiles);
echo $selectedFiles;
?>