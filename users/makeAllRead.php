<?php
//Make the achievements read
$refer=$_SERVER["HTTP_REFERER"];
$refer=explode('/',$refer);
$refer=$refer[count($refer)-2];
$username='user'.$refer;

$type=isset($_POST["type"])?$_POST["type"]:"";

require dirname(getcwd())."//dbconnect.php";
if($type=="") $makeReadSql="UPDATE {$username}_notifications SET `seen`=1 WHERE `seen`=0 AND (`type`=0 OR `type`=-1 OR `type`=-2 OR `type`=-3)";
else $makeReadSql="UPDATE {$username}_notifications SET `seen`=1 WHERE `seen`=0 AND (`type`=1 OR `type`=2 OR `type`=3)";

$conn->execute_query($makeReadSql);
if($conn) echo "1";
else echo "0"; 
?>