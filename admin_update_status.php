<?php
session_start();
include("config.php");

/* UPDATE STATUS */
if(isset($_POST['update_status'])){
    $id = $_POST['id'];
    $type = $_POST['type'];
    $status = $_POST['status'];

    if($type == 'lost'){
        mysqli_query($conn, "UPDATE lost_items SET status='$status' WHERE id='$id'");
    }

    if($type == 'found'){
        mysqli_query($conn, "UPDATE found_items SET status='$status' WHERE id='$id'");
    }

    if($type == 'complaint'){
        mysqli_query($conn, "UPDATE complaints SET status='$status' WHERE id='$id'");
    }

    header("Location: admin_update_status.php");
    exit();
}

/* FETCH DATA */
$lost = mysqli_query($conn, "SELECT * FROM lost_items ORDER BY id DESC");
$found = mysqli_query($conn, "SELECT * FROM found_items ORDER BY id DESC");
$complaints = mysqli_query($conn, "SELECT * FROM complaints ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Status</title>

<style>
body {
    margin:0;
    font-family:'Segoe UI';
    background:#0f172a;
    color:white;
}

/* SIDEBAR */
.sidebar {
    width:240px;
    height:100vh;
    position:fixed;
    background:#020617;
    padding:20px;
}

.sidebar a {
    display:block;
    padding:10px;
    margin:8px 0;
    color:#cbd5f5;
    text-decoration:none;
    border-radius:8px;
}

.sidebar a:hover {
    background:#1e293b;
}

/* CONTENT */
.content {
    margin-left:260px;
    padding:20px;
}

/* TABLE */
.table-box {
    background:#1e293b;
    padding:20px;
    border-radius:12px;
    margin-bottom:20px;
}

table {
    width:100%;
    border-collapse:collapse;
}

th, td {
    padding:10px;
    text-align:center;
}

th {
    background:#1e3a8a;
}

tr:hover {
    background:#0f172a;
}

/* FORM */
select {
    padding:6px;
    border-radius:6px;
}

button {
    padding:6px 10px;
    border:none;
    border-radius:6px;
    background:#22c55e;
    color:white;
    cursor:pointer;
}
</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>SmartResQ</h2>

    <a href="admin_dashboard.php">Dashboard</a>
    <a href="view_users.php">View Users</a>
    <a href="admin_update_status.php">Update Status</a>
    <a href="view_lost_items.php">Lost Items</a>
    <a href="view_found_items.php">Found Items</a>
    <a href="view_complaints.php">Complaints</a>
    <a href="admin_settings.php">Settings</a>
    <a href="admin_logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<h2>Update Status</h2>

<!-- LOST ITEMS -->
<div class="table-box">
<h3>Lost Items</h3>
<table>
<tr>
<th>Name</th>
<th>Item</th>
<th>Status</th>
<th>Update</th>
</tr>

<?php while($row = mysqli_fetch_assoc($lost)){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['item']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>
<form method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<input type="hidden" name="type" value="lost">

<select name="status">
<option value="pending">Pending</option>
<option value="found">Found</option>
</select>

<button name="update_status">Update</button>
</form>
</td>
</tr>
<?php } ?>

</table>
</div>

<!-- FOUND ITEMS -->
<div class="table-box">
<h3>Found Items</h3>
<table>
<tr>
<th>Name</th>
<th>Item</th>
<th>Status</th>
<th>Update</th>
</tr>

<?php while($row = mysqli_fetch_assoc($found)){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['item']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>
<form method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<input type="hidden" name="type" value="found">

<select name="status">
<option value="unclaimed">Unclaimed</option>
<option value="returned">Returned</option>
</select>

<button name="update_status">Update</button>
</form>
</td>
</tr>
<?php } ?>

</table>
</div>

<!-- COMPLAINTS -->
<div class="table-box">
<h3>Complaints</h3>
<table>
<tr>
<th>Name</th>
<th>Issue</th>
<th>Status</th>
<th>Update</th>
</tr>

<?php while($row = mysqli_fetch_assoc($complaints)){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['issue']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>
<form method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<input type="hidden" name="type" value="complaint">

<select name="status">
<option value="pending">Pending</option>
<option value="in_progress">In Progress</option>
<option value="solved">Solved</option>
</select>

<button name="update_status">Update</button>
</form>
</td>
</tr>
<?php } ?>

</table>
</div>

</div>

</body>
</html>