<?php

require "dbconnect.php";
function banUser($username, $banLength="7 days"){
$time=time();
$time=(string)$time;
$banUrl=substr($time,4);
global $conn;

$directory="notices/$username";
if (!is_dir($directory)) 
    mkdir($directory, 0777, true);

$filename = "notices/$username/$banUrl.php";
$file = fopen($filename, 'w');

$currentDate = date('Y-m-d');
$banEnd = date('Y-m-d', strtotime($currentDate . " + $banLength")); 

$currentDateTime = date('Y-m-d H:i:s');

$inserBanData="INSERT INTO `suspended_users` (`userid`,`suspensionStart`,`suspensionEnd`, `banPageId`) VALUES (?,'$currentDateTime', ?,?)";
$conn->execute_query($inserBanData,[$username,$banEnd,$banUrl]);

$insertIntoBanData="INSERT INTO `suspended_users` (`userid`,`suspensionStart`,`suspensionEnd`, `banPageId`) VALUES (?,'$currentDateTime', ?,?)";
$conn->execute_query($insertIntoBanData,[$username,$banEnd,$banUrl]);

if ($file) {
    fwrite($file, "<?php \$parent=dirname(dirname(getcwd())); require \$parent.\"/banNotice.php\";?>");
    fclose($file);
} else 
    echo "Failed to create the file.";
}
?>