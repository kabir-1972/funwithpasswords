<?php

require "dbconnect.php";

$puzzleIdSQL="SELECT `id` FROM `questions` ORDER BY `id` DESC LIMIT 1";
$puzzleIdData=$conn->execute_query($puzzleIdSQL);

if($puzzleIdData->num_rows==0) $puzzleId=1;
else $puzzleId=($puzzleIdData->fetch_assoc()["id"])+1;

if($puzzleId=="")return;

$base64_string =isset($_POST['file_data'])?$_POST['file_data']:"";
$file_name = isset($_POST['file_name'])?$_POST['file_name']:"";


if($base64_string==""||$file_name=="") return;

    if (strpos($base64_string, 'base64,') !== false) 
    $base64_string = explode('base64,', $base64_string)[1];
    $parentFolder = __DIR__.'/puzzleImages';
    $childFolder = __DIR__.'/puzzleImages'.'/'.$puzzleId;
    $filePath = $childFolder.'/'.$file_name;
    $file_data = base64_decode($base64_string);

    
if (!file_exists($parentFolder))  mkdir($parentFolder, 0777, true);
if (!file_exists($childFolder))  mkdir($childFolder, 0777, true);


    if (file_put_contents($filePath, $file_data)) 
        echo "File '$file_name' uploaded successfully!";
    else echo "0";
?>