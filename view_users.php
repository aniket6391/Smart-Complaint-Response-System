<?php
session_start();
include("config.php");

/* DELETE USER */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    header("Location: view_users.php");
    exit();
}

/* FETCH USERS */
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Users</title>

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

/* HEADER */
.header {
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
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
    padding:12px;
    text-align:center;
}

th {
    background:#1e3a8a;
}

tr:hover {
    background:#0f172a;
}

/* BUTTON */
.delete-btn {
    background:#ef4444;
    padding:6px 12px;
    border-radius:6px;
    color:white;
    text-decoration:none;
}
</style>

</head>
assets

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

<div class="header">
    <h2>All Users</h2>
</div>

<div class="table-box">

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($users)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['role']; ?></td>
<td>
<a class="delete-btn" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete user?')">
Delete
</a>
</td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>