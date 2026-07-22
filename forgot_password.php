<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>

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
    <h2>🔐 Forgot Password</h2>
    <p>Enter your registered email to receive OTP</p>

    <form method="POST" action="send_otp.php">
        <input type="email" name="email" placeholder="Enter Email Address" required>
        <button type="submit">Send OTP</button>
    </form>

    <a href="login.php" class="link">← Back to Login</a>
</div>

</body>
</html>