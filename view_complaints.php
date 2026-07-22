<?php
session_start();
include("config.php");

/* DELETE COMPLAINT */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM complaints WHERE id='$id'");
    header("Location: view_complaints.php");
    exit();
}

/* FETCH DATA */
$complaints = mysqli_query($conn, "SELECT * FROM complaints ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Complaints</title>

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

/* TABLE BOX */
.table-box {
    background:#1e293b;
    padding:20px;
    border-radius:12px;
}

/* TABLE */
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

/* STATUS */
.status {
    padding:5px 10px;
    border-radius:10px;
    font-size:12px;
    color:white;
}

.pending { background:#f59e0b; }
.in_progress { background:#3b82f6; }
.solved { background:#22c55e; }

/* DELETE BUTTON */
.delete-btn {
    background:#ef4444;
    padding:6px 12px;
    border-radius:6px;
    color:white;
    text-decoration:none;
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

<div class="header">
    <h2>Complaints</h2>
</div>

<div class="table-box">

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Section</th>
<th>Issue</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($complaints)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['section']; ?></td>
<td><?php echo $row['issue']; ?></td>
<td><?php echo $row['complaint_date']; ?></td>

<td>
<span class="status <?php echo strtolower($row['status'] ?? 'pending'); ?>">
<?php echo $row['status'] ?? 'pending'; ?>
</span>
</td>

<td>
<a class="delete-btn" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete complaint?')">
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