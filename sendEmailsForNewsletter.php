<?php
$email=isset($_POST["email"])?$_POST["email"]:"";

require "dbconnect.php";

if($email=="") return;

$email=urldecode($email);
$date = date("Y-m-d H:i:s");

$lookForEmailSQL="SELECT * FROM `emailsfornewsletter` WHERE `email`=?";
$lookForEmail=$conn->execute_query($lookForEmailSQL,[$email]);
if($lookForEmail->num_rows>0)
    echo "Email Already Accepted For Newsletter on ". date('F \<\s\p\a\n\ \i\d\=\'\n\u\m\b\e\r\'\>j, Y\<\/\s\p\a\n\> \a\t \<\s\p\a\n\ \i\d\=\'\n\u\m\b\e\r\'\>H:i:s\<\/\s\p\a\n\> \(\U\T\C\)', strtotime($lookForEmail->fetch_assoc()["addedDate"]));
else{
    $insertEmail="INSERT INTO `emailsfornewsletter` (`email`, `addedDate`) VALUES (?,$date)";
    $insertEmailResult=$conn->execute_query($insertEmail,[$email]);
    if($insertEmailResult) echo "Email Accepted For Newsletter Successfully";
    else echo '0';
}

?>