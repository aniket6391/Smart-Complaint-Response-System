<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

include 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$email = $_POST['email'];

// check email exists
$result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if(mysqli_num_rows($result) == 0){
    die("Email not registered!");
}

// generate OTP
$otp = rand(100000, 999999);

$expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

mysqli_query($conn, "
UPDATE users 
SET otp='$otp', otp_expiry='$expiry' 
WHERE email='$email'
");
$_SESSION['email'] = $email;

// send email
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'wwhitedevil000@gmail.com'; // 🔁 change
    $mail->Password = 'jwfg itsu fugb xxhw';   // 🔁 change
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('wwhitedevil000@gmail.com', 'Complaint System');
    $mail->addAddress($email);

    $mail->Subject = 'Password Reset OTP';
    $mail->Body = "Your OTP is: $otp";

    $mail->send();

    header("Location: verify_otp.php");

} catch (Exception $e) {
    echo "Mailer Error: " . $mail->ErrorInfo;
}
?>