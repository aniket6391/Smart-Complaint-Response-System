<?php
include("config.php");

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $section = $_POST['section'];
    $mobile = $_POST['mobile'];
    $date = $_POST['lost_date'];
    $item = $_POST['item'];
    $description = $_POST['description'];

    // Validation
    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        echo "<script>alert('Invalid mobile number!');</script>";
        exit();
    }

    $query = "INSERT INTO lost_items (name, section, contact, lost_date, item, description) 
    VALUES ('$name','$section','$mobile','$date','$item','$description')";

    mysqli_query($conn,$query);

    $msg = "✅ Report Submitted Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Report Lost Item</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    height: 100vh;
}

.container {
    width: 420px;
    margin: 60px auto;
    background: rgba(255, 255, 255, 0.08);
    padding: 35px;
    border-radius: 15px;
    backdrop-filter: blur(12px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    color: #fff;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.1);
    color: #fff;
    font-size: 14px;
}

input::placeholder, textarea::placeholder {
    color: #ccc;
}

input:focus, textarea:focus {
    background: rgba(255,255,255,0.15);
}

button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(45deg, #00c6ff, #0072ff);
    color: #fff;
    border: none;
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
    font-weight: bold;
}
</style>

</head>

<body>

<div class="container">
    <h2>Report Lost Item</h2>

    <?php if(isset($msg)) echo "<p class='msg'>$msg</p>"; ?>

    <form method="POST" onsubmit="return validateMobile()">

        <input type="text" name="name" placeholder="Full Name" required>

        <input type="text" name="section" placeholder="Section / Class" required>

        <input type="text" id="mobile" name="mobile" maxlength="10" pattern="[0-9]{10}" required placeholder="Enter 10-digit mobile">

        <input type="date" name="lost_date" required>

        <input type="text" name="item" placeholder="Lost Item Name" required>

        <textarea name="description" placeholder="Describe the item (color, brand, etc.)"></textarea>

        <button name="submit">Submit Report</button>

    </form>
</div>
<script>
function validateMobile() {
    let mobile = document.getElementById("mobile").value;
    if (mobile.length !== 10 || isNaN(mobile)) {
        alert("Enter valid 10-digit mobile number");
        return false;
    }
    return true;
}
</script>
</body>
</html>