<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Verify OTP</title>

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

/* OTP boxes */
.otp-box {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}

.otp-box input {
    width: 45px;
    height: 50px;
    font-size: 20px;
    text-align: center;
    border: 1px solid #ccc;
    border-radius: 6px;
    outline: none;
}

.otp-box input:focus {
    border-color: #6a5acd;
}

/* Button */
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

/* Resend */
.resend {
    margin-top: 15px;
    font-size: 14px;
}

.resend a {
    color: #2e4a7d;
    text-decoration: none;
    font-weight: bold;
}

.resend a:hover {
    text-decoration: underline;
}

.link {
    margin-top: 10px;
    display: block;
    color: #555;
    text-decoration: none;
}
</style>

</head>
<body>

<div class="container">
    <h2>🔢 Verify OTP</h2>
    <p>Enter the 6-digit OTP sent to your email</p>

    <form method="POST" action="check_otp.php" onsubmit="combineOTP()">

        <div class="otp-box">
            <input type="text" maxlength="1" oninput="moveNext(this,1)">
            <input type="text" maxlength="1" oninput="moveNext(this,2)">
            <input type="text" maxlength="1" oninput="moveNext(this,3)">
            <input type="text" maxlength="1" oninput="moveNext(this,4)">
            <input type="text" maxlength="1" oninput="moveNext(this,5)">
            <input type="text" maxlength="1" oninput="moveNext(this,6)">
        </div>

        <!-- Hidden input -->
        <input type="hidden" name="otp" id="otp">

        <button type="submit">Verify OTP</button>
    </form>

    <div class="resend">
        Didn’t receive OTP? <a href="forgot_password.php">Resend</a>
    </div>

    <a href="login.php" class="link">← Back to Login</a>
</div>

<script>
// move cursor automatically
function moveNext(current, nextIndex) {
    if (current.value.length === 1) {
        let inputs = document.querySelectorAll(".otp-box input");
        if (nextIndex < inputs.length) {
            inputs[nextIndex].focus();
        }
    }
}

// combine OTP values
function combineOTP() {
    let otp = "";
    let inputs = document.querySelectorAll(".otp-box input");
    inputs.forEach(input => otp += input.value);
    document.getElementById("otp").value = otp;
}
</script>

</body>
</html>