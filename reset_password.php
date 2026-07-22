<?php
session_start();

// block unauthorized access
if(!isset($_SESSION['verified'])){
    header("Location: forgot_password.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>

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
    margin-bottom: 10px;
    color: #2c3e50;
}

p {
    margin-bottom: 25px;
    color: #555;
}

.input-group {
    position: relative;
}

input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    outline: none;
    font-size: 15px;
}

input:focus {
    border-color: #6a5acd;
}

/* Show password icon */
.toggle {
    position: absolute;
    right: 12px;
    top: 12px;
    cursor: pointer;
    font-size: 14px;
    color: #555;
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
    transition: 0.3s;
}

button:hover {
    background: #1f355a;
}

.link {
    margin-top: 15px;
    display: block;
    color: #555;
    text-decoration: none;
}

.link:hover {
    color: #2e4a7d;
}
</style>

</head>
<body>

<div class="container">
    <h2>🔑 Reset Password</h2>
    <p>Create a new secure password</p>

    <form method="POST" action="1Updt_password.php">

        <div class="input-group">
            <input type="password" name="password" id="password" placeholder="New Password" required>
            <span class="toggle" onclick="togglePassword('password')">👁</span>
        </div>

        <div class="input-group">
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
            <span class="toggle" onclick="togglePassword('confirm_password')">👁</span>
        </div>

        <button type="submit">Update Password</button>
    </form>

    <a href="login.php" class="link">← Back to Login</a>
</div>

<script>
// show/hide password
function togglePassword(id) {
    let input = document.getElementById(id);
    input.type = input.type === "password" ? "text" : "password";
}
</script>

</body>
</html>