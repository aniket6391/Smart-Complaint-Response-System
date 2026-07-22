<?php
session_start();
include("config.php");

$admin_name = $_SESSION['admin_name'] ?? 'Admin';

// FETCH COUNTS
$total_lost = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM lost_items"));
$total_found = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM found_items"));
$total_complaints = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM complaints"));
$total_users = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));

// RECENT DATA
$lostQuery = mysqli_query($conn, "SELECT * FROM lost_items ORDER BY id DESC LIMIT 2");
$complaintQuery = mysqli_query($conn, "SELECT * FROM complaints ORDER BY id DESC LIMIT 2");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>


<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins;}

body{
    display:flex;
    background:#eef2f7;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    height:100vh;
    background:linear-gradient(180deg,#1e3c72,#2a5298);
    color:#fff;
    padding:20px;
    position:fixed;
}

.logo{
    font-size:20px;
    font-weight:600;
    margin-bottom:20px;
}

.admin-box{
    margin-bottom:25px;
}

.admin-box span{
    font-size:13px;
    opacity:.7;
}

.admin-box h3{
    font-weight:700;
}

.sidebar a{
    display:block;
    padding:12px;
    color:#fff;
    text-decoration:none;
    border-radius:8px;
    margin-bottom:10px;
    transition:.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
}

/* MAIN */
.main{
    margin-left:240px;
    width:100%;
    padding:20px 30px;
}

/* HEADER */
.header{
    background:#fff;
    border-radius:12px;
    padding:15px;
    position:relative;
    margin-bottom:25px;
    text-align:center;
}

.header h1{
    font-weight:600;
    letter-spacing:2px;
}

.header:before,
.header:after{
    content:"";
    position:absolute;
    top:50%;
    width:60px;
    height:2px;
    background:#2563eb;
}

.header:before{ left:30%; }
.header:after{ right:30%; }

/* LOGOUT */
.logout{
    position:absolute;
    right:20px;
    top:15px;
    border:2px solid #2563eb;
    padding:6px 15px;
    border-radius:8px;
    text-decoration:none;
    color:#2563eb;
    transition:.3s;
}

.logout:hover{
    background:#2563eb;
    color:#fff;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin-bottom:25px;
}

.card{
    background:#fff;
    padding:20px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card h2{
    font-size:28px;
    margin:10px 0;
}

.card p{
    color:#555;
}

/* TABLE */
.section{
    background:#fff;
    padding:20px;
    border-radius:15px;
    margin-bottom:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.section h3{
    margin-bottom:10px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#1e3c72;
    color:#fff;
    padding:10px;
}

td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #eee;
}

.status{
    padding:5px 12px;
    border-radius:20px;
    font-size:12px;
    color:#fff;
}

.pending{ background:orange; }
.solved{ background:green; }

/* RESPONSIVE */
@media(max-width:900px){
    .cards{
        grid-template-columns:repeat(2,1fr);
    }
}
</style>

</head>


<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">🚀 SmartResQ</div>

    <div class="admin-box">
        <span>ADMIN</span>
        <h3><?php echo strtoupper($admin_name); ?></h3>
    </div>

    <a href="#">Dashboard</a>
    <a href="view_users.php">View Users</a>
    <a href="admin_update_status.php">Update Status</a>
    <a href="view_lost_items.php">Lost Items</a>
    <a href="view_found_items.php">Found Items</a>
    <a href="view_complaints.php">Complaints</a>
    <a href="view_emergency.php">Emergency Alerts</a>
    <a href="admin_settings.php">Settings</a>
    <a href="admin_logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<!-- HEADER -->
<div class="header">
    <h1>DASHBOARD</h1>
    <a href="admin_logout.php" class="logout">Logout</a>
</div>

<!-- CARDS -->
<div class="cards">
    <div class="card">
        <h2><?php echo $total_lost; ?></h2>
        <p>Total Lost Items</p>
    </div>

    <div class="card">
        <h2><?php echo $total_found; ?></h2>
        <p>Total Found Items</p>
    </div>

    <div class="card">
        <h2><?php echo $total_complaints; ?></h2>
        <p>Total Complaints</p>
    </div>

    <div class="card">
        <h2><?php echo $total_users; ?></h2>
        <p>Total Users</p>
    </div>
</div>

<!-- LOST ITEMS -->
<div class="section">
<h3>Recent Lost Items</h3>
<table>
<tr>
<th>Name</th><th>Section</th><th>Item</th><th>Date</th><th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($lostQuery)){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['section']; ?></td>
<td><?php echo $row['item']; ?></td>
<td><?php echo $row['lost_date']; ?></td>
<td><span class="status pending">Pending</span></td>
</tr>
<?php } ?>

</table>
</div>

<!-- COMPLAINTS -->
<div class="section">
<h3>Recent Complaints</h3>
<table>
<tr>
<th>Name</th><th>Section</th><th>Issue</th><th>Date</th><th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($complaintQuery)){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['section']; ?></td>
<td><?php echo $row['issue']; ?></td>
<td><?php echo $row['complaint_date']; ?></td>
<td><span class="status pending">Pending</span></td>
</tr>
<?php } ?>

</table>
</div>

</div>

</body>
</html>