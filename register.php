<?php
session_start();
include "config.php";

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $full_name = $_POST['full_name'] ?? '';
    $student_id = $_POST['student_id'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $department = $_POST['department'] ?? '';
    $year = $_POST['year'] ?? '';

    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // ✅ 1. Check empty fields
    if(empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill all required fields!";
    }


    // ✅ Validate phone number (must be exactly 10 digits)
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    $error = "Contact number must be exactly 10 digits!";
}

    // ✅ 2. Check password match
    elseif($password !== $confirm_password) {
        $error = "Passwords do not match!";
    }

    // ✅ 3. Check password length
    elseif(strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    }

    else {

        // ✅ 4. Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // ✅ 5. Check if email already exists
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if(mysqli_num_rows($check) > 0) {
            $error = "Email already registered!";
        } else {

            // ✅ 6. Insert into database
            mysqli_query($conn,
"INSERT INTO users (name, email, password, role)
VALUES ('$full_name', '$email', '$hashedPassword', 'user')");

            $success = "Registration successful! Please login.";

            // clear form
            $_POST = array();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Student HelpDesk</title>
    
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
            max-width: 500px;
            padding: 20px;
        }
        
        .form-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        
        h2 {
            text-align: center;
            color: #1e3c72;
            margin-bottom: 10px;
            font-size: 24px;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
            font-size: 14px;
        }
        
        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #1e3c72;
        }
        
        .form-row {
            display: flex;
            gap: 10px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        button {
            width: 100%;
            padding: 12px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
        }
        
        button:hover {
            background: #218838;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        
        .link a {
            color: #1e3c72;
            text-decoration: none;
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
                padding: 20px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-box">
            <h2>📝 Create Account</h2>
            <div class="subtitle">Join Student HelpDesk</div>
            
            <?php if($error): ?>
                <div class="error">❌ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="success">✅ <?php echo $success; ?> <a href="login.php" style="color: #155724;">Login here</a></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="full_name" placeholder="Full Name" required value="<?php echo $_POST['full_name'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <input type="text" name="student_id" placeholder="Student ID" required value="<?php echo $_POST['student_id'] ?? ''; ?>">
                    </div>
                </div>
                
                <input type="email" name="email" placeholder="Email Address" required value="<?php echo $_POST['email'] ?? ''; ?>">
            <input type="text" name="phone" placeholder="Contact" maxlength="10" pattern="[0-9]{10}" required>
                
                <div class="form-row">
                    <div class="form-group">
                        <select name="department">
                            <option value="">Department</option>
                            <option>CSE</option>
                            <option>ECE</option>
                            <option>ME</option>
                            <option>CE</option>
                            <option>BCA</option>
                            <option>MCA</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <select name="year">
                            <option value="">Year</option>
                            <option>1st Year</option>
                            <option>2nd Year</option>
                            <option>3rd Year</option>
                            <option>4th Year</option>
                        </select>
                    </div>
                </div>
                
               <input type="password" name="password" placeholder="Password">
<input type="password" name="confirm_password" placeholder="Confirm Password">

                <button type="submit">Register</button>
            </form>
            
            <div class="link">
                Already have an account? <a href="login.php">Login here</a>
            </div>
            
            <div class="back-home">
                <a href="index.php">← Back to Home</a>
            </div>
        </div>
    </div>
</body>
</html>