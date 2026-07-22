<?php
session_start();
include("config.php");

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['admin_name'];
    $email = $_POST['admin_email'];
    $password = $_POST['admin_password'];
    $confirm = $_POST['confirm_password'];

    if(empty($name) || empty($email) || empty($password)){
        $error = "Please fill all fields!";
    }
    elseif($password != $confirm){
        $error = "Passwords do not match!";
    }
    else{

        // Check email
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0){
            $error = "Email already registered!";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            mysqli_query($conn, "INSERT INTO users (name,email,password,role) 
                                VALUES ('$name','$email','$hash','admin')");

            $success = "Admin registered successfully!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Register - SmartResQ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        /* Flow Container */
        .flow-container {
            max-width: 500px;
            margin: 0 auto;
        }
        
        /* Flow Step Indicator */
        .flow-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        
        .flow-steps::before {
            content: '';
            position: absolute;
            top: 25px;
            left: 0;
            right: 0;
            height: 2px;
            background: rgba(255,255,255,0.3);
            z-index: 0;
        }
        
        .step {
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            position: relative;
            z-index: 1;
            backdrop-filter: blur(5px);
            color: white;
            font-size: 20px;
        }
        
        .step.active {
            background: #28a745;
            box-shadow: 0 0 20px rgba(40,167,69,0.5);
        }
        
        .step-label {
            text-align: center;
            margin-top: 10px;
            font-size: 12px;
            color: white;
        }
        
        /* Form Box */
        .form-box {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: slideUp 0.5s ease;
        }
        
        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        /* Header */
        .box-header {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .logo {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .logo-sub {
            font-size: 12px;
            opacity: 0.9;
        }
        
        .box-header h2 {
            margin-top: 15px;
            font-size: 24px;
        }
        
        .box-header p {
            font-size: 13px;
            opacity: 0.8;
            margin-top: 5px;
        }
        
        /* Form Body */
        .box-body {
            padding: 30px;
        }
        
        input {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 14px;
            transition: 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #1e3c72;
            box-shadow: 0 0 0 3px rgba(30,60,114,0.1);
        }
        
        button {
            width: 100%;
            padding: 14px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
        }
        
        button:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }
        
        /* Navigation Links */
        .nav-links {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            text-align: center;
        }
        
        .nav-links a {
            display: inline-block;
            margin: 5px 10px;
            padding: 8px 20px;
            text-decoration: none;
            border-radius: 25px;
            transition: 0.3s;
        }
        
        .login-link {
            background: #1e3c72;
            color: white;
        }
        
        .login-link:hover {
            background: #2a5298;
            transform: translateY(-2px);
        }
        
        .back-link {
            background: #f0f2f5;
            color: #666;
        }
        
        .back-link:hover {
            background: #e0e0e0;
        }
        
        .info-box {
            background: #e7f3ff;
            padding: 12px;
            border-radius: 10px;
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            color: #1e3c72;
        }
        
        /* Arrow indicator */
        .arrow-down {
            text-align: center;
            margin: 15px 0;
            font-size: 24px;
            color: white;
            animation: bounce 1s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(10px); }
        }
        
        @media (max-width: 480px) {
            .box-body {
                padding: 20px;
            }
            
            .logo {
                font-size: 28px;
            }
            
            .step {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="flow-container">
        <!-- Flow Steps -->
        <div class="flow-steps">
            <div class="step active">1</div>
            <div class="step">2</div>
            <div class="step">3</div>
        </div>
        <div style="display: flex; justify-content: space-between; margin-top: 5px; color: white; font-size: 11px;">
            <span>REGISTER</span>
            <span>LOGIN</span>
            <span>DASHBOARD</span>
        </div>
        
        <div class="arrow-down">▼</div>
        
        <!-- Form Box -->
        <div class="form-box">
            <div class="box-header">
                <div class="logo">🚀 SmartResQ</div>
                <div class="logo-sub">Smart Complaint & Emergency System</div>
                <h2>👑 Admin Registration</h2>
                <p>Create Administrator Account</p>
            </div>
            
            <div class="box-body">
                <?php if($error): ?>
                    <div class="error">❌ <?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="success">✅ <?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <input type="text" name="admin_name" placeholder="Full Name" required 
                           value="<?php echo $_POST['admin_name'] ?? ''; ?>">
                    <input type="email" name="admin_email" placeholder="Email Address" required
                           value="<?php echo $_POST['admin_email'] ?? ''; ?>">
                    <input type="password" name="admin_password" placeholder="Password (min 6 characters)" required>
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                    <button type="submit">📝 Register as Admin</button>
                </form>
                
               
                <div class="nav-links">
                    <a href="admin_login.php" class="login-link">🔐 Already have account? Login →</a>
                    <a href="../index.php" class="back-link">← Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>