<?php
session_start();
include("config.php");

$success = "";
$error = "";

/* ✅ FIX 1: define user_id properly */
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    // fallback admin
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM users WHERE role='admin' LIMIT 1"));
    $user_id = $row['id'];
}

/* ✅ FIX 2: get correct user */
$admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));

/* ================= PROFILE UPDATE ================= */
if (isset($_POST['update_profile'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];

    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    $row = mysqli_fetch_assoc($check);

    if ($row && $row['id'] != $user_id) {
        $error = "Email already used!";
    } else {

        $update = mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id='$user_id'");

        if ($update) {
            $_SESSION['user_name'] = $name;
            $success = "Profile updated successfully!";
        } else {
            $error = "Profile update failed!";
        }
    }

    // refresh data
    $admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));
}

/* ================= PASSWORD CHANGE ================= */
if (isset($_POST['change_password'])) {

    $old = $_POST['old_password'];
    $new = $_POST['new_password'];

    if (!password_verify($old, $admin['password'])) {
        $error = "Old password incorrect!";
    }
    elseif (strlen($new) < 6) {
        $error = "Password must be at least 6 characters!";
    }
    else {

        $hashed = password_hash($new, PASSWORD_DEFAULT);

        $update = mysqli_query($conn, "UPDATE users SET password='$hashed' WHERE id='$user_id'");

        if ($update) {
            $success = "Password changed successfully!";
        } else {
            $error = "Password update failed!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Settings</title>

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

/* GRID */
.grid {
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(320px,1fr));
    gap:20px;
}

/* CARD */
.card {
    background:#1e293b;
    padding:20px;
    border-radius:12px;
}

/* INPUT */
input {
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:6px;
    border:none;
}

/* BUTTON */
button {
    padding:10px;
    border:none;
    border-radius:6px;
    background:#3b82f6;
    color:white;
    cursor:pointer;
}

/* ALERT */
.success { color:#22c55e; }
.error { color:#ef4444; }
</style>

</head>
<link rel="stylesheet" href="assets/style.css">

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

<h2>⚙️ Admin Settings</h2>

<?php if($success) echo "<p class='success'>$success</p>"; ?>
<?php if($error) echo "<p class='error'>$error</p>"; ?>

<div class="grid">

<!-- PROFILE -->
<div class="card">
<h3>👤 Profile</h3>
<form method="POST">
<input type="text" name="name" value="<?php echo $admin['name']; ?>" required>
<input type="email" name="email" value="<?php echo $admin['email']; ?>" required>
<button name="update_profile">Update Profile</button>
</form>
</div>

<!-- PASSWORD -->
<div class="card">
<h3>🔐 Change Password</h3>
<form method="POST">
<input type="password" name="old_password" placeholder="Old Password" required>
<input type="password" name="new_password" placeholder="New Password" required>
<button name="change_password">Change Password</button>
</form>
</div>

<!-- ACCOUNT INFO -->
<div class="card">
<h3>📋 Account Info</h3>
<p><strong>Name:</strong> <?php echo $admin['name']; ?></p>
<p><strong>Email:</strong> <?php echo $admin['email']; ?></p>
<p><strong>Role:</strong> Admin</p>
</div>

<!-- SYSTEM INFO -->
<div class="card">
<h3>⚙️ System Info</h3>
<p>Project: SmartResQ</p>
<p>Version: 1.0</p>
<p>Status: Active</p>
</div>

</div>

</div>

</body>
</html>