<?php
session_start();
include "config.php";

$email = $_SESSION['email'];
$otp = $_POST['otp'];

// check OTP
$res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND otp='$otp'");

if (mysqli_num_rows($res) == 0) {
    echo "Invalid OTP!";
    exit();
}

$row = mysqli_fetch_assoc($res);

// check expiry
if (strtotime($row['otp_expiry']) < time()) {
    echo "OTP expired!";
    exit();
}
?>

<h2>Set New Password</h2>

<form method="POST">
    <input type="password" name="new_password" placeholder="New Password" required>
    <button type="submit" name="save">Update Password</button>
</form>

<?php
if (isset($_POST['save'])) {

    $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "UPDATE users SET password='$new_pass', otp=NULL WHERE email='$email'");

    echo "Password updated successfully! <a href='login.php'>Login</a>";
}
?>