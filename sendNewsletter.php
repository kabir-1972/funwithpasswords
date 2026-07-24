<?php

$email="riyanrumc@gmail.com";

if($email=="") return;

$email=urldecode($email);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

$today = new DateTime();
$startOfPreviousWeek = (clone $today)->modify('last week monday');
$endOfPreviousWeek = (clone $today)->modify('last week sunday');


$puzzleList="";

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
    $mail->Subject = 'Successfully Created Account in FunwithPasswords';
    $mail->Body    = "
<html>
<body>
    <h1 style=\"font-size: 24px; color: #333333; text-align: center;\">Weekly Newsletter</h1>
    <p style=\"font-size: 14px; color: #555555;\">
    Here is the weekly newsletter for the previous week starting from ".$startOfPreviousWeek->format('Y-m-d')." to ". $startOfPreviousWeek->format('Y-m-d')." containing the posts with highest reach: $puzzleList
    </p>
    <p style=\"font-size: 12px; color: #555555;\">Best regards,<br>FunWithPasswords</p>
</body>
</html>
    ";

    $mail->send();
} catch (Exception $e) {
    echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
