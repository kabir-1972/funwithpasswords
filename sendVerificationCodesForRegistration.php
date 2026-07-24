<?php
$email=isset($_POST["email"])?$_POST["email"]:"";
if($email=="") return;
$code = str_pad(random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
require "dbconnect.php";
$currentDateTime = date("Y-m-d H:i:s"); 
$insertCodeIntoSQL="INSERT INTO `verificationCodes` (`email`, `code`, `time`) VALUES (?,?, $currentDateTime)";
$conn->execute_query($insertCodeIntoSQL,[$email,$code]);

$email=urldecode($email);


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/SMTP.php';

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

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Verification Code For Registration';
    $mail->Body    = "
<html>
<body style='font-family: Catamaran'>
    <h1 style=\"font-size: 24px; color: #333333; text-align: center;\">Verification Code For Registration</h1>
    <p style=\"font-size: 14px; color: #555555;\">Your code for registration is: <b>$code</b></p>
    <p style=\"font-size: 12px; color: #555555; text-align: center\">The code would be valid only for 3 minutes (180 seconds). This is a no-reply email.</p>
    <p style=\"font-size: 12px; color: #555555;\">Best regards,<br>FunWithPasswords</p>
</body>
</html>
    ";

    $mail->send();
} catch (Exception $e) {
    echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
