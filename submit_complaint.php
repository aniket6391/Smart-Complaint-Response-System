<?php
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Submit Complaint</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5 col-md-6">
<h3>Submit Complaint</h3>

<form method="POST" class="card p-4 shadow">

<input class="form-control mb-2" type="text" name="title" placeholder="Title" required>

<textarea class="form-control mb-2" name="description" placeholder="Description" required></textarea>

<select class="form-control mb-2" name="type">
<option value="complaint">Complaint</option>
<option value="emergency">Emergency</option>
</select>

<button class="btn btn-primary w-100" name="submit">Submit</button>

</form>

<?php
if (isset($_POST['submit'])) {
    $uid = $_SESSION['user_id'];
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $type = $_POST['type'];

    $conn->query("INSERT INTO complaints (user_id,title,description,type)
                  VALUES ($uid,'$title','$desc','$type')");

    echo "<div class='alert alert-success mt-2'>Complaint Submitted!</div>";
}
?>

</div>

</body>
</html>