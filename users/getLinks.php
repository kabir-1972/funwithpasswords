<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$data = [];

/*
$refer=$_SERVER["HTTP_REFERER"];
$refer=explode('/',$refer);
$refer=$refer[count($refer)-2];
$refer=explode('.',$refer);
$refer=$refer[0];
$username='user'.$refer;
*/

$username="user1";

$parent=dirname(getcwd());
require $parent.'//dbconnect.php';

$getLinkData="SELECT `aboutLinks`,`aboutLinksText` FROM user_additionaldata WHERE `username`=?";
$result=$conn->execute_query($getLinkData,[$username]);

if($result->num_rows==0) echo "$username";
else {
    $row=$result->fetch_assoc();
    $data['aboutLinks']=$row["aboutLinks"];
    $data['aboutLinksText']=$row["aboutLinksText"];
    echo json_encode($data);
}

?>