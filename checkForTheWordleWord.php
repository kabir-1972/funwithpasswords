<?php
$word=isset($_POST["word"])?$_POST["word"]:"";
if($word=="") return;
$word=strtolower($word);

$listofWords=file_get_contents('dictionary/'.$word[0].'-words.txt');
$listofWords=explode(', ',$listofWords);

$position = array_search($word, $listofWords);

if ($position !== false) echo 1;
else echo 0;
?>