<?php
if(!isset($email)) exit();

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
    $mail->AddEmbeddedImage('logo.jpg', 'logo-cid', 'image.jpg', 'base64', 'image/jpeg');
    $mail->Subject = 'Successfully Created Account in FunwithPasswords';
    $mail->Body    = "
<html>
<body style='font-family:Catamaran'>
<table style='display: table;'>
<tr><td><img src='cid:logo-cid' style='max-width: 40px'></td>
<td><h1 style=\"font-size: 36px; color: #333333; text-align: center; display: inline\">Fun with Passwords</h1></td>
</tr></table>
    <h1 style=\"font-size: 24px; color: #333333; text-align: center;\">Registration Successful</h1>
    <p style=\"font-size: 14px; color: #555555;\">
    We welcome your journey that starts from today, with FunwithPasswords. There's a lot to explore, a lot to learn, share and enjoy. Create Puzzles, Share with Friends and Enjoy The Moments. Besh wishes to you.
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
