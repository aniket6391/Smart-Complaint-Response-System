<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

include 'config.php';

$email = $_SESSION['email'];
$enteredOtp = $_POST['otp'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($query);

if ($user) {

    if ($enteredOtp == $user['otp'] && strtotime($user['otp_expiry']) > time()) {

        $_SESSION['verified'] = true;
        header("Location: reset_password.php");
        exit();

    } else {
        echo "Invalid or expired OTP!";
    }

} else {
    echo "User not found!";
}
?>