<?php
if(isset($_POST["username"]))
$myusername=$_POST["username"];
else {echo "An Unknown Error occured. Please Try Again."; exit();}
$loginprecode=isset($_COOKIE["darkPreCodes"])?$_COOKIE["darkPreCodes"]:"";
$logincode=isset($_COOKIE["darkCodes"])?$_COOKIE["darkCodes"]:"";
require "dbconnect.php";
$deletequery= "DELETE FROM user_signin_data WHERE username=? AND logincode=? AND loginprecode=?";
$conn->execute_query($deletequery,[$myusername,$logincode,$loginprecode]);
if($conn)
    echo "Log Out Successful";
else echo "Unknown Error Occured";
?>