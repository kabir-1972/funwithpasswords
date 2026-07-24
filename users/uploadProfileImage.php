<?php
$targetDirectory = dirname(__DIR__ ).'/images/profile/';

$refer=$_SERVER["HTTP_REFERER"];
$refer=explode('/',$refer);
$refer=$refer[count($refer)-2];
$username='user'.$refer;

if (!is_dir($targetDirectory)) mkdir($targetDirectory, 0777, true);

require dirname(getcwd()).'\dbconnect.php';

if (isset($_FILES['file'])) {
    $file = $_FILES['file'];
if ($file['error'] === UPLOAD_ERR_OK) {
        $tempFilePath = $file['tmp_name'];
        $newFileName = $username.'-profile.'.pathinfo($file['name'], PATHINFO_EXTENSION);
        $targetFilePath = $targetDirectory . $newFileName;

        if (move_uploaded_file($tempFilePath, $targetFilePath)) {
            chmod($targetFilePath, 0755); 
            $updateSql="UPDATE user_additionalData SET `image`='$newFileName' WHERE `username`='$username'";
            $result=$conn->execute_query($updateSql);
            if($result) echo '1';
        }
        else  echo '0';
        
    } 
else echo '0';
    } 
else echo '-1';
?>