<?php
$code=isset($_POST["code"])?$_POST["code"]:"";
$email=isset($_POST["email"])?$_POST["email"]:"";
if($code==""||$email=="") {echo "0"; return;}

require "dbconnect.php";

$insertCodeIntoSQL="SELECT * FROM `verificationCodes` WHERE `code`=? AND `email`=? LIMIT 1";
$result=$conn->execute_query($insertCodeIntoSQL,[$code,$email]);

if(!$result){
    echo "-2";
    return;
}

if($result->num_rows==0){
    echo "0";
    return;
}
else {
    $time=$result->fetch_assoc()["time"];
    $currentDateTime = new DateTime();
    $targetDateTime = new DateTime($time);
    $interval = $currentDateTime->getTimestamp() - $targetDateTime->getTimestamp();

    if ($interval > 180) {
        $deletePreviousCode="DELETE FROM `verificationCodes` WHERE `code`=? AND `email`=? AND `time`=?";
        $conn->execute_query($deletePreviousCode,[$code,$email,$time]);
        echo "-1";
} else {
    $deletePreviousCode="DELETE FROM `verificationCodes` WHERE `code`=? AND `email`=? AND `time`=?";
    $conn->execute_query($deletePreviousCode,[$code,$email,$time]);
    echo "1";
}
}
?>