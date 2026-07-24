<?php
$data = [];
$values = [];

$outputLine="";

$getInfo=isset($_POST["info"])?$_POST["info"]:"";

if($getInfo==""||$getInfo=="0") require "achievements1.php";
else if($getInfo=="1") require "achievements2.php";
else require "achievements3.php";

foreach ($data as $innerArray) {
$outputLine.="<div class='achieveContent'>
<p class='achieveTitleName'>$innerArray[0]</p><hr>
<div class='achieveBody'>
<div><p>{$innerArray[1][0]}</p></div>
<div><div class='badges'>
<div class='badgeInfo'><span><img src='/images/tagActivity/bronze.svg'></span><span>{$innerArray[1][1]}</span></div>
<div class='badgeInfo'><span><img src='/images/tagActivity/silver.svg'></span><span>{$innerArray[1][2]}</span></div>
<div class='badgeInfo'><span><img src='/images/tagActivity/gold.svg'></span><span>{$innerArray[1][3]}</span></div>
</div></div>
<div><img src='/images/tagActivity/achieveIcon.svg'></div></div>
</div>
";}

echo $outputLine;
?>