<?php

$refer=$_SERVER["HTTP_REFERER"];
$refer=explode('/',$refer);
$refer=$refer[count($refer)-2];
$username='user'.$refer;

$data=isset($_POST["data"])?$_POST["data"]:"";
if($data==""||$username=="") return;

require dirname(getcwd()).'\\dbconnect.php';

$data=explode(',',$data);
$setting1=$data[0];
$setting2=$data[1];
$setting3=$data[2];
$updateData="UPDATE userprivacy SET `setting1`=?, `setting2`=?, `setting3`=? WHERE `username`='$username'";
$result=$conn->execute_query($updateData,[$data[0],$data[1],$data[2]]);
if($result) echo "1";
else echo "0";
?>