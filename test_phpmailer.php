<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'stjulaehaa01@gmail.com';
    $mail->Password   = 'vmqx efny bvxl lvaa'; 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Pengirim
    $mail->setFrom('stjulaehaa01@gmail.com', 'Zeha');
    $mail->addAddress('sj1645155@gmail.com', 'Eha');

    // Konten
    $mail->isHTML(true);
    $mail->Subject = 'Tes PHPMailer';
    $mail->Body    = '<b>PHPMailer berhasil!</b><br>jawa jawa jawaaaaaaa.';
    $mail->AltBody = 'PHPMailer berhasil!';

    $mail->send();
    echo 'Email berhasil dikirim';
} catch (Exception $e) {
    echo `Email gagal dikirim. Error: {$mail->ErrorInfo}`;
}