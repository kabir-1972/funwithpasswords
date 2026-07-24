<?php
//A php file to check clicking outside the user webpages.. like puzzle edits or solving pagess...
//Make the achievements read as the button is clicked
require "dbconnect.php";

    $securityCode=isset($_COOKIE["fwp_securityCode"])?$_COOKIE["fwp_securityCode"]:"";
    $extraSecurityCode=isset($_COOKIE["fwp_extraSecurityCode"])?$_COOKIE["fwp_extraSecurityCode"]:"";
    if($securityCode==""||$extraSecurityCode=="") return;
    else{
       $checkForSecurity="SELECT username FROM securitycodes WHERE securityCode='$securityCode' AND extraSecurityCode='$extraSecurityCode'";
       $result=$conn->execute_query($checkForSecurity);
       $row=$result->num_rows;
       if($row>0) {
        $username=$result->fetch_assoc()["username"];
       }
       else return;
    }


$type=isset($_POST["type"])?$_POST["type"]:"";

if($type=="") $makeReadSql="UPDATE {$username}_notifications SET `seen`=1 WHERE `seen`=0 AND (`type`=0 OR `type`=-1 OR `type`=-2 OR `type`=-3)";
else $makeReadSql="UPDATE {$username}_notifications SET `seen`=1 WHERE `seen`=0 AND (`type`=1 OR `type`=2 OR `type`=3)";

$conn->execute_query($makeReadSql);
if($conn) echo "1";
else echo "0"; 
?>