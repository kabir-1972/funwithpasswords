<?php
//Count the Number of Notifications

$refer=$_SERVER["HTTP_REFERER"];
$refer=explode('/',$refer);
$refer=$refer[count($refer)-2];
$username='user'.$refer;

$type=isset($_POST["index"])?$_POST["index"]:"";
if($type=='') return;
$limit=20;

$parent=dirname(dirname(getcwd())).'/';
$son=(dirname(getcwd())).'/';
require file_exists($parent.'dbconnect.php')?$parent.'dbconnect.php':$son.'dbconnect.php';


if($type=='a')
    $getPostData = "SELECT * FROM `{$username}_notifications` WHERE `type`=1 OR `type`=2 OR `type`=3";
else $getPostData = "SELECT * FROM `{$username}_notifications` WHERE `type`=0 OR `type`=-1 OR `type`=-2"; 
 
    $achievementRowResult=$conn->execute_query($getPostData);
    $qa=$achievementRowResult->num_rows;
    
    $sets=0;
    if($qa>$limit){
    $sets=(int)($qa/$limit);    
    for($i=0;$i<=$sets;$i++){
    if($i==0)
    echo "<button class='active' id='$type".($i+1)."'>".($i+1)."</button>";
    else echo "<button id='$type".($i+1)."'>".($i+1)."</button>";
    }
    }
?>