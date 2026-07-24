<?php
$name=isset($_POST["name"])?$_POST["name"]:"";
$email=isset($_POST["email"])?$_POST["email"]:"";
$comment=isset($_POST["comment"])?$_POST["comment"]:"";

if($name==""||$comment=="") return;

$currentDateTime = date("Y-m-d H:i:s"); 

$name=urldecode($name);
$email=urldecode($email);
$comment=urldecode($comment);

require "dbconnect.php";

$insertDataIntoFieldSQL="INSERT INTO `contacts` (`name`, `email`, `comment`, `time`) VALUES (?,?,?, $currentDateTime)";
$conn->execute_query($insertDataIntoFieldSQL,[$name,$email,$comment]);
?>