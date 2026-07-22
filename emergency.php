<?php
$conn = new mysqli("localhost", "root", "", "complaint_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $item = $_POST['item'];
    $department = $_POST['department'];
    $report_date = $_POST['report_date'];
    $report_time = $_POST['report_time'];
    $description = $_POST['description'];

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        echo "<script>alert('Enter valid 10-digit mobile number');</script>";
    } else {

        $image = $_FILES['image']['name'];
        $target = "uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);

        $sql = "INSERT INTO emergency_reports 
        (name, phone, item, description, image, status, created_at, department, report_date, report_time)
        VALUES 
        ('$name','$phone','$item','$description','$image','pending',NOW(),'$department','$report_date','$report_time')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Report Submitted Successfully');</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Emergency Report</title>

<style>
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    margin: 0;
    height: 100vh;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Container */
.container {
    width: 420px;
    padding: 20px;
    background: #0b1f2a;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
}

/* Title */
h2 {
    text-align: center;
    color: #ffffff;
    margin-bottom: 15px;
}

/* Labels */
label {
    font-size: 12px;
    color: #cbd5e1;
}

/* Inputs */
input, select, textarea {
    width: 100%;
    padding: 8px;
    margin-top: 4px;
    margin-bottom: 10px;
    border-radius: 6px;
    border: 1px solid #3b82f6;
    background: #122b3c;
    color: #ffffff;
    font-size: 13px;
}

input::placeholder {
    color: #94a3b8;
}

input:focus, select:focus, textarea:focus {
    border-color: #22d3ee;
    outline: none;
    box-shadow: 0 0 5px #22d3ee;
}

/* Textarea */
textarea {
    height: 60px;
    resize: none;
}

/* Button */
button {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: none;
    background: linear-gradient(to right, #22d3ee, #3b82f6);
    color: white;
    font-size: 14px;
    cursor: pointer;
}

button:hover {
    opacity: 0.9;
}
</style>

<script>
function validateForm() {
    let phone = document.forms["myForm"]["phone"].value;

    if (!/^[0-9]{10}$/.test(phone)) {
        alert("Enter valid 10-digit mobile number");
        return false;
    }
    return true;
}
</script>

</head>
<body>

<div class="container">
    <h2>Emergency Report</h2>

    <form name="myForm" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">

        <label>Full Name</label>
        <input type="text" name="name" placeholder="Enter your name" required>

        <label>Mobile Number</label>
        <input type="text" name="phone" maxlength="10" placeholder="10-digit number" required>

        <label>Emergency Item</label>
        <input type="text" name="item" placeholder="Enter item" required>

        <label>Department</label>
        <select name="department" required>
            <option value="">Select Department</option>
            <option value="MCA">MCA</option>
            <option value="BCA">BCA</option>
            <option value="MBA">MBA</option>
        </select>

        <label>Date</label>
        <input type="date" name="report_date" required>

        <label>Time</label>
        <input type="time" name="report_time" required>

        <label>Description</label>
        <textarea name="description" placeholder="Describe emergency" required></textarea>

        <label>Upload Image</label>
        <input type="file" name="image" required>

        <button type="submit" name="submit">Submit Report</button>

    </form>
</div>

</body>
</html>