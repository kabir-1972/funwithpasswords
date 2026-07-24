<?php
/*
$email=isset($_POST["email"])?$_POST["email"]:"";
if($email=="") {
    echo "2";
    return;
}

$email=urldecode($email);
*/

error_reporting(E_ALL);       // Report all types of errors
ini_set('display_errors', 1); // Display errors on the screen


$email="riyanrumc@gmail.com";
require "dbconnect.php";

   
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/SMTP.php';

$checkInGoogleSignInTable="SELECT * FROM `googleLogins` WHERE `email`=?";
$googleCheck=$conn->execute_query($checkInGoogleSignInTable,[$email]);

$checkInUserRegistrationTable="SELECT * FROM `user_data` WHERE `email`=?";
$userDataCheck=$conn->execute_query($checkInUserRegistrationTable,[$email]);

if($googleCheck->num_rows>0||$userDataCheck->num_rows>0||1){

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'mail.funwithpasswords.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'services@funwithpasswords.com';
    $mail->Password = 'kabir1971@@';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Recipients
    $mail->setFrom('services@funwithpasswords.com', 'Fun with Passwords');
    $mail->addAddress("$email"); 


    $resetToken=generateRandomStringForToken();
    $timestamp=time();

    $insertIntoVerificationLinksSQL="INSERT INTO `verification_links` (`email`,`token`, `timestamp`) VALUES (?,?,?)";
    $conn->execute_query($insertIntoVerificationLinksSQL,[$email,$resetToken,$timestamp]);

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Verification Code For Registration';
    $mail->Body    = "
<html>
<body style='font-family: Catamaran'>
    <h1 style=\"font-size: 24px; color: #333333; text-align: center;\">Verification Link For Password Retrieval</h1>
    <p style=\"font-size: 14px; color: #555555;\">You have requested for a password retrieval for your account in <a href=\"funwithpasswords.com\" style='text-decoration: none; color: cadetblue'>funwithpassword.com</a>. This verification link <b><a href=\"https://funwithpasswords.com/resetPassword.php?resetToken=$resetToken&auth_time=$timestamp\" style='text-decoration: none; color: cadetblue'>here</a></b> is required to change the password and sign in again on the site.</p>
    <p style=\"font-size: 12px; color: #555555; text-align: center\">The link would be valid only for 3 minutes (180 seconds). This is a no-reply email.</p>
    <p style=\"font-size: 12px; color: #555555;\">Best regards,<br>FunWithPasswords</p>
</body>
</html>
    ";

    $mail->send();
    echo "1";
} catch (Exception $e) {
    echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
} 
}

else
    echo "-1";

function generateRandomStringForToken($length = 50) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ-_';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charactersLength - 1)];
    }
    return $randomString;
}
?>