<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'] ?? 'Student';

// Sample data for logged-in user
$my_lost_items = [
    ['name' => 'Dell Laptop', 'location' => 'Library, 3rd Floor', 'date' => '2024-01-15', 'status' => 'pending'],
    ['name' => 'Student ID Card', 'location' => 'College Canteen', 'date' => '2024-01-10', 'status' => 'in_progress'],
];

$my_found_items = [
    ['name' => 'Mathematics Book', 'location' => 'Classroom 203', 'date' => '2024-01-05', 'status' => 'returned'],
];

$my_complaints = [
    ['title' => 'Slow WiFi in Hostel', 'location' => 'Boys Hostel Block C', 'date' => '2024-01-12', 'status' => 'pending'],
    ['title' => 'Canteen Food Quality', 'location' => 'Central Canteen', 'date' => '2024-01-08', 'status' => 'resolved'],
];

$total_lost = count($my_lost_items);
$total_found = count($my_found_items);
$total_returned = 0;
$active_complaints = 0;

foreach($my_lost_items as $item) {
    if($item['status'] == 'returned') $total_returned++;
}
foreach($my_complaints as $complaint) {
    if($complaint['status'] == 'pending') $active_complaints++;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Student HelpDesk</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
        }
        
        /* Header - Same as homepage */
        .header {
            background: #1e3c72;
            color: white;
            padding: 15px 20px;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .nav {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 20px;
            font-weight: bold;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            padding: 8px 15px;
            border-radius: 5px;
        }
        
        .logout-btn {
            background: #dc3545;
        }
        
        .logout-btn:hover {
            background: #c82333;
        }
        
        /* Container */
        .container {
            max-width: 1200px;
            margin: 100px auto 30px;
            padding: 0 20px;
        }
        
        /* Welcome Box - Same hero style */
        .welcome-box {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 40px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .welcome-box h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        /* Stats Cards - Same as homepage stats */
        .stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        
        .stat-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            min-width: 150px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #1e3c72;
        }
        
        .stat-label {
            color: #666;
            margin-top: 10px;
            font-size: 14px;
        }
        
        /* Section Title */
        .section-title {
            font-size: 24px;
            margin: 30px 0 20px;
            color: #1e3c72;
            text-align: center;
        }
        
        /* Quick Actions - Same as homepage features */
        .actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .action-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .action-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .action-card h3 {
            margin-bottom: 10px;
            color: #1e3c72;
        }
        
        .action-card p {
            color: #666;
            font-size: 14px;
        }
        
        /* Items Section - Same as homepage items */
        .items-section {
            margin-bottom: 30px;
        }
        
        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
        }
        
        .item-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #1e3c72;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        .item-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #1e3c72;
        }
        
        .category {
            display: inline-block;
            background: #e3f2fd;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 12px;
            margin-bottom: 10px;
        }
        
        .location {
            color: #666;
            font-size: 14px;
            margin: 10px 0;
        }
        
        .date {
            color: #999;
            font-size: 12px;
            margin: 5px 0;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 12px;
            margin-top: 10px;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-progress {
            background: #cce5ff;
            color: #004085;
        }
        
        .status-resolved, .status-returned {
            background: #d4edda;
            color: #155724;
        }
        
        .empty-message {
            text-align: center;
            color: #999;
            padding: 40px;
            background: white;
            border-radius: 10px;
        }
        
        /* Footer - Same as homepage */
        .footer {
            background: #1e3c72;
            color: white;
            text-align: center;
            padding: 30px;
            margin-top: 50px;
        }
        
        @media (max-width: 768px) {
            .container {
                margin-top: 80px;
            }
            
            .stats {
                gap: 15px;
            }
            
            .stat-box {
                min-width: 120px;
                padding: 15px;
            }
            
            .stat-number {
                font-size: 28px;
            }
            
            .welcome-box h1 {
                font-size: 24px;
            }
        }
        .sos-button {
    position: fixed;
    bottom: 25px;
    right: 25px;
    width: 70px;
    height: 70px;
    background: red;
    color: white;
    font-size: 28px;
    border-radius: 50%;
    text-align: center;
    line-height: 70px;
    text-decoration: none;
    z-index: 9999;

    animation: pulse 1.2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); box-shadow: 0 0 5px red; }
    50% { transform: scale(1.15); box-shadow: 0 0 25px red; }
    100% { transform: scale(1); box-shadow: 0 0 5px red; }
}
    </style>
</head>
<body>
    <!-- Header - Same as homepage -->
    <div class="header">
        <div class="nav">
            <div class="logo">🎓 Student HelpDesk</div>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="dashboard.php" style="background: #2a5298;">Dashboard</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </div>
    
    <div class="container">
        <!-- Welcome Box -->
        <div class="welcome-box">
            <h1>Welcome back, <?php echo htmlspecialchars($user_name); ?>! 👋</h1>
            <p>Here's your personal dashboard - Track all your activities at one place</p>
        </div>
        
        <!-- Statistics -->
        <div class="stats">
            <div class="stat-box">
                <div class="stat-number"><?php echo $total_lost; ?></div>
                <div class="stat-label">Items Lost</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $total_found; ?></div>
                <div class="stat-label">Items Found</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $total_returned; ?></div>
                <div class="stat-label">Returned</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $active_complaints; ?></div>
                <div class="stat-label">Active Complaints</div>
            </div>
        </div>
     <!-- Quick Actions -->
<h2 class="section-title">Quick Actions</h2>
<div class="actions">
    
    <div class="action-card" onclick="window.location.href='report_lost.php'">
        <div class="action-icon">🔍</div>
        <h3>Report Lost Item</h3>
        <p>Lost your laptop, phone, or ID card?</p>
    </div>
    
    <div class="action-card" onclick="window.location.href='report_found.php'">
        <div class="action-icon">🤝</div>
        <h3>Report Found Item</h3>
        <p>Found something? Help return it</p>
    </div>
    
    <div class="action-card" onclick="window.location.href='complaint.php'">
        <div class="action-icon">📢</div>
        <h3>Raise Complaint</h3>
        <p>WiFi, canteen, or facility issues</p>
    </div>
    
    <div class="action-card" onclick="window.location.href='track.php'">
        <div class="action-icon">📍</div>
        <h3>Track Items</h3>
        <p>Check status of your reports</p>
    </div>

</div>
        <!-- My Lost Items -->
        <h2 class="section-title">📦 My Lost Items</h2>
        <div class="items-section">
            <?php if(count($my_lost_items) > 0): ?>
                <div class="items-grid">
                    <?php foreach($my_lost_items as $item): ?>
                    <div class="item-card">
                        <div class="item-title"><?php echo $item['name']; ?></div>
                        <div class="category">Lost Item</div>
                        <div class="location">📍 <?php echo $item['location']; ?></div>
                        <div class="date">📅 <?php echo $item['date']; ?></div>
                        <?php if($item['status'] == 'pending'): ?>
                            <span class="status-badge status-pending">⏳ Pending</span>
                        <?php elseif($item['status'] == 'in_progress'): ?>
                            <span class="status-badge status-progress">🔄 In Progress</span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-message">No lost items reported yet</div>
            <?php endif; ?>
        </div>
        
        <!-- My Found Items -->
        <h2 class="section-title">🤝 My Found Items</h2>
        <div class="items-section">
            <?php if(count($my_found_items) > 0): ?>
                <div class="items-grid">
                    <?php foreach($my_found_items as $item): ?>
                    <div class="item-card">
                        <div class="item-title"><?php echo $item['name']; ?></div>
                        <div class="category">Found Item</div>
                        <div class="location">📍 Found at: <?php echo $item['location']; ?></div>
                        <div class="date">📅 <?php echo $item['date']; ?></div>
                        <?php if($item['status'] == 'returned'): ?>
                            <span class="status-badge status-returned">✅ Returned</span>
                        <?php else: ?>
                            <span class="status-badge status-pending">⏳ Awaiting Claim</span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-message">No found items reported yet</div>
            <?php endif; ?>
        </div>
        
        <!-- My Complaints -->
        <h2 class="section-title">📢 My Complaints</h2>
        <div class="items-section">
            <?php if(count($my_complaints) > 0): ?>
                <div class="items-grid">
                    <?php foreach($my_complaints as $complaint): ?>
                    <div class="item-card">
                        <div class="item-title">⚠️ <?php echo $complaint['title']; ?></div>
                        <div class="category">Complaint</div>
                        <div class="location">📍 <?php echo $complaint['location']; ?></div>
                        <div class="date">📅 <?php echo $complaint['date']; ?></div>
                        <?php if($complaint['status'] == 'pending'): ?>
                            <span class="status-badge status-pending">⏳ Pending</span>
                        <?php elseif($complaint['status'] == 'in_progress'): ?>
                            <span class="status-badge status-progress">🔄 In Progress</span>
                        <?php else: ?>
                            <span class="status-badge status-resolved">✅ Resolved</span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-message">No complaints filed yet</div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Footer - Same as homepage -->
    <div class="footer">
        <p><strong>Emergency Numbers:</strong> Security: 100 | Medical: 101 | Fire: 102</p>
        <p>📍 Lost & Found Desk: Admin Block, Room 101</p>
        <p>© 2026 Student HelpDesk - Made by <b>Aniket Sharma</b></p>
    </div>
    
    <script>
        function showMessage(action) {
            alert("🔔 " + action + "\n\nThis feature will be available soon!");
        }
    </script>

    <!-- SOS Button -->
<a href="emergency.php" class="sos-button">🚨</a>
</body>
</html>