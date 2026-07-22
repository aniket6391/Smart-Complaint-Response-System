<?php
include("config.php");

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $section = $_POST['section'];
    $mobile = $_POST['mobile'];
    $date = $_POST['found_date'];
    $item = $_POST['item'];
    $description = $_POST['description'];

    // Mobile validation
    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        echo "<script>alert('Invalid mobile number!');</script>";
        exit();
    }

    $query = "INSERT INTO found_items (name, section, contact, found_date, item, description) 
    VALUES ('$name','$section','$mobile','$date','$item','$description')";

    mysqli_query($conn,$query);

    $msg = "✅ Found Item Report Submitted!";
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Report Found Item</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #1d4350, #a43931);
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
    color: #00ffcc;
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
    background: linear-gradient(45deg, #00ff99, #00cc66);
    border: none;
    color: #000;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.05);
}

.msg {
    background: rgba(0,255,150,0.15);
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 10px;
}

</style>

</head>

<body>

<div class="container">
    <h2>Report Found Item</h2>

  <?php
if(isset($_GET['success']) && $_GET['success'] == 1){
    echo "<p class='msg'>✅ Found Item Submitted Successfully!</p>";
}
?>

    <form method="POST">

        <input type="text" name="name" placeholder="Full Name" required>

        <input type="text" name="section" placeholder="Section / Class" required>

        <input type="text" id="mobile" name="mobile" maxlength="10" pattern="[0-9]{10}" required placeholder="Enter 10-digit mobile">

        <input type="text" name="item" placeholder="Item Found" required>
        <input type="date" name="found_date" required>

        <textarea name="description" placeholder="Describe the item (color, brand, etc.)"></textarea>

        <button name="submit">Submit</button>

    </form>
</div>
<script>
if (window.location.search.includes('success=1')) {
    window.history.replaceState({}, document.title, "report_found.php");
}
</script>
</body>
</html>