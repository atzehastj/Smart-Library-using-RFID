<?php
require __DIR__ . '/vendor/autoload.php';

// use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\PHPMailer;

$mail = new PHPMailer();
echo 'Autoload OK sesuai harapan 👍.';
?>

// buat config >> folder nya 
// nama file nya bebas >> untuk konfigurasi email, kaya host, pw google, 