<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function sendVerificationEmail($email, $username, $token)
{
    $mail = new PHPMailer(true);

    try {

        // SMTP Settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'am08755223446@gmail.com';
        $mail->Password = 'gzrc djsf zqrt myux';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Sender
        $mail->setFrom('am08755223446@gmail.com', 'Registration Portal');

        // Receiver
        $mail->addAddress($email, $username);

        // Email
        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Email';

        $verification_link =
            "http://localhost/Registration_portal/verify.php?token=" . $token;

        $mail->Body = "
            <h2>Hello $username</h2>
            <p>Thank you for registering.</p>
            <p>Please click the button below to verify your email:</p>

            <a href='$verification_link'
               style='padding:10px 20px;
                      background:#007bff;
                      color:white;
                      text-decoration:none;'>
                Verify Email
            </a>

            <p>If you did not create this account, ignore this email.</p>
        ";

        $mail->send();

        return true;

    } catch (Exception $e) {

        return false;
    }
}
?>