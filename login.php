<?php
session_start();
include "config.php";

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(empty($email) || empty($password)) {
        $error = "Please fill all fields!";
    } else {

        // check user from database
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows == 1) {

            $user = $result->fetch_assoc();

            // verify password
            if(password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];

                header("Location: dashboard.php");
                exit();

            } else {
                $error = "Wrong password!";
            }

        } else {
            $error = "User not registered!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Student HelpDesk</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }
        
        .form-box {
            background: white;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        
        h2 {
            text-align: center;
            color: #1e3c72;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
            font-size: 14px;
        }
        
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }
        
        input:focus {
            outline: none;
            border-color: #1e3c72;
        }
        
        .checkbox-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 15px 0;
        }
        
        .checkbox-group label {
            display: flex;
            align-items: center;
            font-size: 14px;
            cursor: pointer;
        }
        
        .checkbox-group input {
            width: auto;
            margin: 0 5px 0 0;
        }
        
        .checkbox-group a {
            color: #1e3c72;
            text-decoration: none;
            font-size: 14px;
        }
        
        button {
            width: 100%;
            padding: 12px;
            background: #1e3c72;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
        }
        
        button:hover {
            background: #2a5298;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .demo-box {
            background: #e7f3ff;
            padding: 10px;
            border-radius: 5px;
            margin: 15px 0;
            text-align: center;
            font-size: 13px;
        }
        
        .demo-credentials {
            background: #e7f3ff;
            padding: 10px;
            border-radius: 5px;
            margin: 15px 0;
            font-size: 13px;
        }
        
        .demo-credentials p {
            margin: 5px 0;
        }
        
        .link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        
        .link a {
            color: #1e3c72;
            text-decoration: none;
            font-weight: bold;
        }
        
        .link a:hover {
            text-decoration: underline;
        }
        
        .back-home {
            text-align: center;
            margin-top: 15px;
        }
        
        .back-home a {
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 15px;
            }
            
            .form-box {
                padding: 25px;
            }

            .forgot-link {
    color: #1e3a8a;
    text-decoration: none;
    font-size: 14px;
}

.forgot-link:hover {
    text-decoration: underline;
}
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-box">
            <h2>🔐 Login</h2>
            <div class="subtitle">Access your student account</div>
            
            <?php if($error): ?>
                <div class="error">❌ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
               <input type="email" name="email" placeholder="Email Address" required
value="<?php echo $_COOKIE['email'] ?? ''; ?>">

               <input type="password" name="password" placeholder="Password" required
value="<?php echo $_COOKIE['password'] ?? ''; ?>">
                
                <div class="checkbox-group">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">

    

   

</div>
                    <a href="forgot_password.php">Forgot Password?</a>
                </div>
                
                <button type="submit">Login</button>
            </form>
            
            
            
            <div class="link">
                New user? <a href="register.php">Create an account</a>
            </div>
            
            <div class="back-home">
                <a href="index.php">← Back to Home</a>
            </div>
        </div>
    </div>
</body>
</html>