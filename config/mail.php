<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

function sendOTP($recipientEmail, $otp) {
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'dummyyehh@gmail.com';
    $mail->Password = 'rdnlqpiuxrvmarjr';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('dummyyehh@gmail.com', 'SPMCentre');
    $mail->addAddress($recipientEmail);

    $mail->isHTML(true);
    $mail->Subject = 'SPMCentre Password Reset OTP';

    $mail->Body = "
    <h2>SPMCentre Password Reset</h2>
    <p>Your OTP is: </p>
    <h1>$otp</h1>
    <p>This OTP will expire in 5 minutes.</p>
    ";

    $mail->send();

    return true;
}

function sendAdminInvitationOTP($recipientEmail, $otp){

$mail = new PHPMailer(true);

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;


$mail->Username = 'dummyyehh@gmail.com';
$mail->Password = 'rdnlqpiuxrvmarjr';

$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;

$mail->setFrom('dummyyehh@gmail.com', 'SPMCentre');
$mail->addAddress($recipientEmail);

$mail->isHTML(true);
$mail->Subject = 'SPMCentre Admin Account Invitation';

$mail->Body = "

<h2>Welcome to SPMCentre!</h2>
<p>Your admin account invitation has been created.</p>
<p>Your verification OTP is :</p>
<h1>$otp</h1>
<p>This OTP expires in 5 minutes.</p>
";

$mail->send();

return true;

}
