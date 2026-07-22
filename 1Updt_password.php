<?php
session_start();
include "config.php";

if (!isset($_SESSION['email'])) {
    die("Session expired. Please try again.");
}

$email = $_SESSION['email'];

$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

if($password !== $confirm){
    die("Passwords do not match!");
}

// hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// update DB
mysqli_query($conn, "
UPDATE users 
SET password='$hashedPassword', otp=NULL, otp_expiry=NULL 
WHERE email='$email'
");

session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Password Updated</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    height: 100vh;
    background: linear-gradient(135deg, #6a5acd, #836fff);
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    background: #f4f4f4;
    padding: 40px;
    border-radius: 12px;
    width: 400px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

h2 {
    color: #2c3e50;
    margin-bottom: 10px;
}

.success-icon {
    font-size: 50px;
    color: green;
    margin-bottom: 15px;
}

p {
    color: #555;
    margin-bottom: 25px;
}

button {
    width: 100%;
    padding: 12px;
    background: #2e4a7d;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #1f355a;
}
</style>

</head>
<body>

<div class="container">
    <div class="success-icon">✅</div>
    <h2>Password Updated</h2>
    <p>Your password has been successfully changed.</p>

    <a href="login.php">
        <button>Go to Login</button>
    </a>
</div>

</body>
</html>