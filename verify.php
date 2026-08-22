<?php

require_once 'PHPMailer/src/Exception.php';
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();

    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    $mail->Username = 'am08755223446@gmail.com';
    $mail->Password = 'tpgc iubu jbfc xfkf';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom(
        'am08755223446@gmail.com',
        'Registration Portal'
    );

    $mail->addAddress('USER_EMAIL@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = 'Registration Verification OTP';
    $mail->Body = 'Hello! Your verification code is <b>123456</b>';

    $mail->send();

    echo 'Email successfully sent!';

} catch (Exception $e) {

    echo 'Email could not be sent. Error: ' . $mail->ErrorInfo;
}
?>