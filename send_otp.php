<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

$mail = new PHPMailer(true);

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;

$mail->Username = 'xyz@gmail.com';
$mail->Password = 'your_password';

$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('xyz@gmail.com','JournalX');

$mail->addAddress($_SESSION['email']);

$mail->isHTML(true);

$mail->Subject = 'JournalX OTP';

$mail->Body = "Your OTP is: ".$_SESSION['otp'];

$mail->send();

?>