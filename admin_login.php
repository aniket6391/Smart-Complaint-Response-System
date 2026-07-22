<?php
session_start();
include("config.php");

$error = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND role='admin'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row['password'])){
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_name'] = $row['name'];

            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Admin not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI';
    background: linear-gradient(135deg, #667eea, #764ba2);
}

/* MAIN CONTAINER */
.container {
    max-width: 480px;
    margin: auto;
}

/* STEPS */
.steps {
    margin: 50px auto 15px;
    position: relative;
}

.steps-line {
    position: absolute;
    top: 18px;
    left: 0;
    right: 0;
    height: 2px;
    background: rgba(255,255,255,0.3);
}

.step-container {
    display: flex;
    justify-content: space-between;
}

.step {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255,255,255,0.4);
    text-align: center;
    line-height: 40px;
    color: white;
    transition: 0.3s;
}

.step.active {
    background: #28a745;
    transform: scale(1.1);
}

/* LABELS */
.labels {
    display: flex;
    justify-content: space-between;
    color: white;
    font-size: 13px;
}

/* ARROW */
.arrow {
    margin: 15px auto;
    text-align: center;
    color: white;
    font-size: 24px;
    animation: bounce 1.5s infinite;
}

@keyframes bounce {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(10px); }
}

/* CARD */
.card {
    margin: 0 auto 50px;
    border-radius: 20px;
    overflow: hidden;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    box-shadow: 0 10px 35px rgba(0,0,0,0.3);
    animation: fadeIn 1s ease;
}

@keyframes fadeIn {
    from {opacity:0; transform:translateY(20px);}
    to {opacity:1; transform:translateY(0);}
}

/* HEADER */
.card-header {
    background: #2c4a7a;
    color: white;
    text-align: center;
    padding: 40px;
}

.card-header h1 {
    margin: 0;
    font-size: 28px;
}

.card-header h2 {
    margin-top: 10px;
}

/* FORM */
.card-body {
    padding: 30px;
}

/* FLOAT INPUT */
.input-group {
    position: relative;
    margin: 18px 0;
}

.input-group input {
    width: 100%;
    padding: 14px;
    border-radius: 10px;
    border: 1px solid #ccc;
    outline: none;
}

.input-group label {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    background: white;
    padding: 0 5px;
    color: gray;
    transition: 0.3s;
}

.input-group input:focus + label,
.input-group input:valid + label {
    top: -8px;
    font-size: 12px;
    color: #2c4a7a;
}

/* BUTTON */
.btn {
    width: 100%;
    padding: 15px;
    border-radius: 10px;
    border: none;
    background: #28a745;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    background: #218838;
    transform: scale(1.03);
}

/* LINKS */
.link-btn {
    display: block;
    text-align: center;
    margin-top: 18px;
    padding: 12px;
    border-radius: 25px;
    background: #2c4a7a;
    color: white;
    text-decoration: none;
}

.back {
    display: block;
    text-align: center;
    margin-top: 12px;
    color: gray;
    text-decoration: none;
}

/* ERROR */
.error {
    color: red;
    text-align: center;
    margin-bottom: 10px;
}
</style>

</head>

<body>

<div class="container">

    <!-- STEPS -->
    <div class="steps">
        <div class="steps-line"></div>
        <div class="step-container">
            <div class="step active">1</div>
            <div class="step active">2</div>
            <div class="step">3</div>
        </div>
    </div>

    <!-- LABELS -->
    <div class="labels">
        <span>REGISTER</span>
        <span>LOGIN</span>
        <span>DASHBOARD</span>
    </div>

    <!-- ARROW -->
    <div class="arrow">▼</div>

    <!-- CARD -->
    <div class="card">

        <div class="card-header">
            <h1>🚀 SmartResQ</h1>
            <p>Smart Complaint & Emergency System</p>
            <h2>👑 Admin Login</h2>
            <p>Access Administrator Account</p>
        </div>

        <div class="card-body">

            <?php if(!empty($error)) echo "<div class='error'>$error</div>"; ?>

            <form method="POST">

                <div class="input-group">
                    <input type="email" name="email" required>
                    <label>Email Address</label>
                </div>

                <div class="input-group">
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>

                <button class="btn" name="login">🔒 Login as Admin</button>

            </form>

            <a href="admin_register.php" class="link-btn">
                🔐 Don’t have account? Register →
            </a>

            <a href="index.php" class="back">← Back to Home</a>

        </div>

    </div>

</div>

</body>
</html>