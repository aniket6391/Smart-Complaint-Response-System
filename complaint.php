<?php
include("config.php");

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $complaint = $_POST['complaint'];

    // Mobile validation
    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        echo "<script>alert('Invalid mobile number!');</script>";
        exit();
    }

    $query = "INSERT INTO complaints (name, contact, complaint) 
    VALUES ('$name','$mobile','$complaint')";

    mysqli_query($conn,$query);

    $msg = "✅ Complaint Submitted Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Raise Complaint</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #232526, #414345);
}

.container {
    width: 420px;
    margin: 70px auto;
    background: rgba(255,255,255,0.08);
    padding: 35px;
    border-radius: 15px;
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    color: #fff;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #ff4d4d;
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: none;
    background: rgba(255,255,255,0.1);
    color: #fff;
    font-size: 14px;
}

input::placeholder, textarea::placeholder {
    color: #ccc;
}

input:focus, textarea:focus {
    background: rgba(255,255,255,0.15);
    outline: none;
}

button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(45deg, #ff416c, #ff4b2b);
    border: none;
    color: white;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.05);
}

.msg {
    text-align: center;
    color: #00ffcc;
    margin-bottom: 10px;
}
</style>

</head>

<body>

<div class="container">
    <h2>Raise Complaint</h2>

    <?php
    if(isset($_GET['success'])){
        echo "<p class='msg'>✅ Complaint Submitted Successfully!</p>";
    }
    ?>

    <form method="POST">

        <input type="text" name="name" placeholder="Full Name" required>

        <input type="text" name="section" placeholder="Section / Class" required>

        <input type="text" id="mobile" name="mobile" maxlength="10" pattern="[0-9]{10}" required placeholder="Enter 10-digit mobile">

        <input type="date" name="complaint_date" required>

        <input type="text" name="issue" placeholder="Issue Type (WiFi, Canteen...)" required>

        <textarea name="details" placeholder="Describe your issue"></textarea>

        <button name="submit">Submit Complaint</button>

    </form>
</div>

</body>
</html>