<?php
if(isset($_COOKIE["fwp_securityCode"])||isset($_COOKIE["fwp_extraSecurityCode"])){
      require "dbconnect.php";
      $checkForSecurity="SELECT username FROM securitycodes WHERE securityCode=? AND extraSecurityCode=?";
      $result=$conn->execute_query($checkForSecurity,[$_COOKIE["fwp_securityCode"],$_COOKIE["fwp_extraSecurityCode"]]);
      if($result->num_rows!=0){
        $username_=$result->fetch_assoc();
        $username=$username_["username"];
        $getXPSQL="SELECT `xp` FROM `user_additionaldata` WHERE `username`=?";
        $getXp=$conn->execute_query($getXPSQL,[$username]);
        $xp=$getXp->fetch_assoc()["xp"];
        if($xp<300) echo "12";
        else if($xp<750) echo "15"; 
        else if($xp<1500) echo "18";
        else echo "20";
      }
}
else echo "12";
?>