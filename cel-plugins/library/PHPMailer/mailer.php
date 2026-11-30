<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer.php';
require 'SMTP.php';
require 'Exception.php';



$mail = new PHPMailer;
$mail->isSMTP();
$mail->Host = getenv('PORTAL_SMTP_HOST') ?: '127.0.0.1';
$mail->Port = (int) (getenv('PORTAL_SMTP_PORT') ?: 587);
$mail->SMTPSecure = getenv('PORTAL_SMTP_SECURITY') ?: PHPMailer::ENCRYPTION_STARTTLS;
$mail->Username = getenv('PORTAL_SMTP_USER') ?: '';
$mail->Password = getenv('PORTAL_SMTP_PASSWORD') ?: '';
$mail->SMTPAuth = $mail->Username !== '';
