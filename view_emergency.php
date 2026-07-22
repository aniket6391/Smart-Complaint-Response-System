<?php
session_start();
include("config.php");

/* PROTECT */
if(!isset($_SESSION['admin_name'])){
    header("Location: admin_login.php");
    exit();
}

/* UPDATE STATUS */
if(isset($_POST['update_status'])){
    $id = $_POST['id'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE emergency_reports SET status='$status' WHERE id='$id'");
}

/* FETCH DATA */
$data = mysqli_query($conn, "SELECT * FROM emergency_reports ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Emergency Alerts</title>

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

/* STATUS COLORS */
.pending { background:#f59e0b; }
.progress { background:#3b82f6; }
.found { background:#22c55e; }
.resolved { background:#10b981; }

.status-badge {
    padding:5px 10px;
    border-radius:8px;
    color:white;
}

/* BUTTON */
button {
    padding:5px 10px;
    border:none;
    border-radius:6px;
    background:#3b82f6;
    color:white;
    cursor:pointer;
}

/* IMAGE */
img {
    width:60px;
    border-radius:6px;
}
</style>

</head>


<body>

<div class="sidebar">
    <h2>SmartResQ</h2>

    <a href="admin_dashboard.php">Dashboard</a>
    <a href="view_users.php">View Users</a>
    <a href="admin_update_status.php">Update Status</a>
    <a href="view_lost_items.php">Lost Items</a>
    <a href="view_found_items.php">Found Items</a>
    <a href="view_complaints.php">Complaints</a>
    <a href="view_emergency.php">🚨 Emergency</a>
    <a href="admin_settings.php">Settings</a>
    <a href="admin_logout.php">Logout</a>
</div>

<div class="content">

<h2>🚨 Emergency Alerts</h2>

<div class="table-box">

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Dept</th>
<th>Item</th>
<th>Description</th>
<th>Date</th>
<th>Time</th>
<th>Image</th>
<th>Status</th>
<th>Update</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['department']; ?></td>
<td><?php echo $row['item']; ?></td>
<td><?php echo $row['description']; ?></td>
<td><?php echo $row['report_date']; ?></td>
<td><?php echo $row['report_time']; ?></td>

<td>
<?php if($row['image']){ ?>
<img src="uploads/<?php echo $row['image']; ?>">
<?php } ?>
</td>

<td>
<span class="status-badge <?php echo strtolower($row['status']); ?>">
<?php echo $row['status']; ?>
</span>
</td>

<td>
<form method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<select name="status">
<option <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
<option <?php if($row['status']=='In Progress') echo 'selected'; ?>>In Progress</option>
<option <?php if($row['status']=='Found') echo 'selected'; ?>>Found</option>
<option <?php if($row['status']=='Resolved') echo 'selected'; ?>>Resolved</option>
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