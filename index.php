<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <title>Student HelpDesk - Lost & Found + Complaint System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
        }
        
        /* Header */
        .header {
            background: #1e3c72;
            color: white;
            padding: 15px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .container {
            max-width: 1200px;
            margin: auto;
            padding: 0 20px;
        }
        
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
        }
        
        .logo i {
            margin-right: 10px;
        }
        
        .nav-links {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: 0.3s;
        }
        
        .nav-links a:hover {
            background: rgba(255,255,255,0.2);
        }
        
        /* Button Styles */
        .btn-register {
            background: #28a745;
            color: white !important;
            font-weight: bold;
        }
        
        .btn-register:hover {
            background: #218838 !important;
            transform: translateY(-2px);
        }
        
        .btn-login {
            background: white;
            color: #1e3c72 !important;
            font-weight: bold;
        }
        
        .btn-login:hover {
            background: #f0f0f0;
            transform: translateY(-2px);
        }
        
        /* Mobile menu button */
        .mobile-menu-btn {
            display: none;
            font-size: 24px;
            cursor: pointer;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 100px 0 60px;
            margin-top: 60px;
        }
        
        .hero-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .hero-text {
            flex: 1;
            padding-right: 50px;
        }
        
        .hero-text h1 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .hero-text p {
            font-size: 18px;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .hero-stats {
            flex: 1;
            display: flex;
            gap: 20px;
        }
        
        .stat-box {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            flex: 1;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
        }
        
        .stat-label {
            margin-top: 10px;
            font-size: 14px;
        }
        
        /* Buttons */
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #ff6b35;
            color: white;
        }
        
        .btn-primary:hover {
            background: #ff5722;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: white;
            color: #1e3c72;
            margin-left: 15px;
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        /* Features */
        .features {
            padding: 60px 0;
            background: white;
        }
        
        .section-title {
            text-align: center;
            font-size: 36px;
            margin-bottom: 50px;
            color: #1e3c72;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .feature-card {
            text-align: center;
            padding: 30px;
            border-radius: 15px;
            background: #f8f9fa;
            transition: 0.3s;
            cursor: pointer;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            font-size: 50px;
            margin-bottom: 20px;
        }
        
        .feature-card h3 {
            margin-bottom: 15px;
            color: #1e3c72;
        }
        
        /* Lost & Found Section */
        .items-section {
            padding: 60px 0;
            background: #f0f2f5;
        }
        
        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }
        
        .item-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: 0.3s;
        }
        
        .item-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .item-title {
            font-size: 20px;
            font-weight: bold;
            color: #1e3c72;
            margin-bottom: 10px;
        }
        
        .item-category {
            display: inline-block;
            padding: 4px 12px;
            background: #e3f2fd;
            color: #1e3c72;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 15px;
        }
        
        .item-location {
            color: #666;
            font-size: 14px;
            margin: 10px 0;
        }
        
        .item-time {
            color: #999;
            font-size: 12px;
        }
        
        .claim-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 15px;
            width: 100%;
        }
        
        .claim-btn:hover {
            background: #218838;
        }
    /* SOS Button */
.sos-button {
    position: fixed;
    bottom: 20px;
    right: 20px;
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

    /* ✅ THIS WAS MISSING */
    animation: pulse 1.2s infinite;
}

/* Animation */
@keyframes pulse {
    0% {
        transform: scale(1);
        box-shadow: 0 0 5px red;
    }
    50% {
        transform: scale(1.05);
        box-shadow: 0 0 20px red;
    }
    100% {
        transform: scale(1);
        box-shadow: 0 0 5px red;
    }
}
        /* Footer */
        .footer {
            background: #1e3c72;
            color: white;
            padding: 40px 0 20px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .footer-section h4 {
            margin-bottom: 20px;
        }
        
        .footer-section p {
            line-height: 1.6;
            color: #ccc;
        }
        
        .emergency-numbers p {
            margin: 10px 0;
        }
        
        .copyright {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: #ccc;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-text h1 {
                font-size: 32px;
            }
            
            .hero-content {
                flex-direction: column;
            }
            
            .hero-text {
                padding-right: 0;
                margin-bottom: 30px;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .nav-links {
                display: none;
                width: 100%;
                flex-direction: column;
                margin-top: 15px;
            }
            
            .nav-links.show {
                display: flex;
            }
            
            .nav-links a {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="nav">
                <div class="logo">
                    S M A R T _ R E S Q
                </div>
               
               <div class="nav-links">
    <a href="#home">Home</a>
    <a href="#lost">Lost</a>
    <a href="#found">Found</a>
    <a href="#complaints">Complaints</a>

    <a href="register.php" class="btn-register">Register</a>
    <a href="login.php" class="btn-login">Login</a>
        <a href="admin_login.php" style="background: #dc3545;"> Admin</a>
</div>
            </div>
        </div>
    </div>
    
    <!-- Hero Section -->
    <div class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Lost Something? <br>Found Something?</h1>
                    <p>Your one-stop solution for lost & found items, campus complaints, and emergency support. Made by students for students!</p>
                    <div>
                        <a href="register.php" class="btn btn-primary"> Report Lost Item</a>
                        <a href="register.php" class="btn btn-secondary"> Report Found Item</a>
                    </div>
                    <div style="margin-top: 20px;">
                        <p style="font-size: 14px;">✨ New here? <a href="register.php" style="color: #ff6b35; font-weight: bold;">Create an account</a> to report items or raise complaints</p>
                    </div>
                </div>
                <div class="hero-stats">
                    <div class="stat-box">
                        <div class="stat-number">24</div>
                        <div class="stat-label">Items Lost</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">18</div>
                        <div class="stat-label">Items Found</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">12</div>
                        <div class="stat-label">Returned</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Features -->
    <div class="features">
        <div class="container">
            <h2 class="section-title">How Can We Help You?</h2>
            <div class="features-grid">
                <div class="feature-card" onclick="redirectToRegister()">
                    <div class="feature-icon">🔍</div>
                    <h3>Report Lost Item</h3>
                    <p>Lost your laptop, ID card, or phone? Report it here and we'll help you find it.</p>
                    <small style="color: #28a745;">👉 Click to get started</small>
                </div>
                <div class="feature-card" onclick="redirectToRegister()">
                    <div class="feature-icon">🤝</div>
                    <h3>Report Found Item</h3>
                    <p>Found something that belongs to someone else? Help return it to the owner.</p>
                    <small style="color: #28a745;">👉 Click to get started</small>
                </div>
                <div class="feature-card" onclick="redirectToRegister()">
                    <div class="feature-icon">📢</div>
                    <h3>Raise Complaint</h3>
                    <p>Have an issue with WiFi, canteen, or facilities? Let us know.</p>
                    <small style="color: #28a745;">👉 Click to get started</small>
                </div>
                <div class="feature-card" onclick="redirectToRegister()">
                    <div class="feature-icon">🚨</div>
                    <h3>Emergency SOS</h3>
                    <p>In danger? Press the SOS button for immediate help from campus security.</p>
                    <small style="color: #28a745;">👉 Click to get started</small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Lost Items Section -->
    <div class="items-section" id="lost">
        <div class="container">
            <h2 class="section-title">📦 Recently Lost Items</h2>
            <div class="items-grid">
                <div class="item-card">
                    <div class="item-title">💻 Dell Laptop</div>
                    <span class="item-category">Electronics</span>
                    <div class="item-location">📍 Last seen: Central Library, 3rd Floor</div>
                    <div class="item-location">👤 Lost by: Rahul Sharma (CSE 3rd Year)</div>
                    <div class="item-time">🕒 Lost 2 hours ago</div>
                    <button class="claim-btn" onclick="redirectToRegister()">I Found This! (Login Required)</button>
                </div>
                
                <div class="item-card">
                    <div class="item-title">🪪 Student ID Card</div>
                    <span class="item-category">Documents</span>
                    <div class="item-location">📍 Last seen: College Canteen</div>
                    <div class="item-location">👤 Lost by: Priya Patel (BCA 2nd Year)</div>
                    <div class="item-time">🕒 Lost Yesterday</div>
                    <button class="claim-btn" onclick="redirectToRegister()">I Found This! (Login Required)</button>
                </div>
                
                <div class="item-card">
                    <div class="item-title">📱 iPhone 13</div>
                    <span class="item-category">Electronics</span>
                    <div class="item-location">📍 Last seen: Basketball Court</div>
                    <div class="item-location">👤 Lost by: Amit Kumar (ME 4th Year)</div>
                    <div class="item-time">🕒 Lost 5 hours ago</div>
                    <button class="claim-btn" onclick="redirectToRegister()">I Found This! (Login Required)</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Found Items Section -->
    <div class="items-section" id="found" style="background: white;">
        <div class="container">
            <h2 class="section-title">🤝 Recently Found Items</h2>
            <div class="items-grid">
                <div class="item-card">
                    <div class="item-title">📚 Engineering Mathematics Book</div>
                    <span class="item-category">Books</span>
                    <div class="item-location">📍 Found at: Lecture Hall Complex</div>
                    <div class="item-location">👤 Found by: Security Guard</div>
                    <div class="item-location">🏢 Kept at: Security Office</div>
                    <div class="item-time">🕒 Found 3 hours ago</div>
                    <button class="claim-btn" onclick="redirectToRegister()">Claim Item (Login Required)</button>
                </div>
                
                <div class="item-card">
                    <div class="item-title">🎧 Boat Wireless Headphones</div>
                    <span class="item-category">Accessories</span>
                    <div class="item-location">📍 Found at: Computer Lab 203</div>
                    <div class="item-location">👤 Found by: Lab Assistant</div>
                    <div class="item-location">🏢 Kept at: Lab Office</div>
                    <div class="item-time">🕒 Found 1 day ago</div>
                    <button class="claim-btn" onclick="redirectToRegister()">Claim Item (Login Required)</button>
                </div>
                
                <div class="item-card">
                    <div class="item-title">💼 Black Wallet</div>
                    <span class="item-category">Accessories</span>
                    <div class="item-location">📍 Found at: Parking Area</div>
                    <div class="item-location">👤 Found by: Student Volunteer</div>
                    <div class="item-location">🏢 Kept at: Lost & Found Desk</div>
                    <div class="item-time">🕒 Found 2 days ago</div>
                    <button class="claim-btn" onclick="redirectToRegister()">Claim Item (Login Required)</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Complaints -->
    <div class="items-section" id="complaints">
        <div class="container">
            <h2 class="section-title">📢 Recent Campus Complaints</h2>
            <div class="items-grid">
                <div class="item-card">
                    <div class="item-title">⚠️ WiFi Issue in Hostel</div>
                    <div class="item-location">📍 Location: Boys Hostel Block C</div>
                    <div class="item-location">📝 Complaint: Very slow internet speed since 2 days</div>
                    <div class="item-time">🕒 Reported: 2 days ago | Status: ⏳ Pending</div>
                </div>
                
                <div class="item-card">
                    <div class="item-title">🍔 Canteen Food Quality</div>
                    <div class="item-location">📍 Location: Central Canteen</div>
                    <div class="item-location">📝 Complaint: Poor food quality during lunch hours</div>
                    <div class="item-time">🕒 Reported: 5 days ago | Status: ✅ Resolved</div>
                </div>
                
                <div class="item-card">
                    <div class="item-title">💡 Broken Street Light</div>
                    <div class="item-location">📍 Location: Academic Block Road</div>
                    <div class="item-location">📝 Complaint: Street light not working for a week</div>
                    <div class="item-time">🕒 Reported: 3 days ago | Status: 🔄 In Progress</div>
                </div>
            </div>
            <div style="text-align: center; margin-top: 30px;">
                <a href="register.php" class="btn btn-primary" style="background: #1e3c72;">➕ Raise a New Complaint</a>
            </div>
        </div>
    </div>
    
    <!-- Call to Action Banner -->
    <div style="background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 50px 0; text-align: center;">
        <div class="container">
            <h2 style="margin-bottom: 20px;">Join Student HelpDesk Today!</h2>
            <p style="font-size: 18px; margin-bottom: 30px;">Create a free account to report lost/found items and track complaints</p>
            <a href="register.php" class="btn" style="background: white; color: #28a745; font-size: 18px; padding: 15px 40px;">
                📝 Register Now - It's Free!
            </a>
            <p style="margin-top: 20px; font-size: 14px;">Already have an account? <a href="login.php" style="color: white; font-weight: bold;">Login here</a></p>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="footer" id="contact">
        <div class="container">
            <div class="footer-content">
                
                
                <div class="footer-section emergency-numbers">
                    <h4>🚨 Emergency Contacts</h4>
                    <p>📞 Campus Security: 100</p>
                    <p>🚑 Medical Room: 101</p>
                    <p>🔥 Fire Safety: 102</p>
                    <p>📱 Student Helpline: 1800-123-4567</p>
                </div>
                
                <div class="footer-section">
                    <h4>📍 Important Locations</h4>
                    <p>🏢 Lost & Found Desk: Admin Block, Room 101</p>
                    <p>📋 Complaint Cell: Student Union Office</p>
                    <p>⏰ Working Hours: 9:00 AM - 5:00 PM</p>
                </div>
                
                <div class="footer-section">
                    <h4>🔗 Quick Links</h4>
                    <p><a href="register.php" style="color: white; text-decoration: none;">📝 Register</a></p>
                    <p><a href="login.php" style="color: white; text-decoration: none;">🔑 Login</a></p>
                    <p><a href="#" style="color: white; text-decoration: none;">❓ FAQ</a></p>
                    <p><a href="#" style="color: white; text-decoration: none;">📞 Contact Us</a></p>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2026 Student HelpDesk - Made by <b>Aniket Sharma</b></p>
            </div>
        </div>
    </div>
    
   
 
    
    <script>
        // Mobile menu toggle
        function toggleMenu() {
            const navLinks = document.getElementById('navLinks');
            navLinks.classList.toggle('show');
        }
        
        // Redirect to register page
        function redirectToRegister() {
            if(confirm("🔐 This feature requires an account.\n\nWould you like to Register or Login?")) {
                window.location.href = "register.php";
            }
        }
        
      
        // Smooth scrolling for navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if(target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                    // Close mobile menu if open
                    document.getElementById('navLinks').classList.remove('show');
                }
            });
        });
        
        // Auto-refresh stats (just for demo)
        let lostCount = 24;
        let foundCount = 18;
        
        setInterval(() => {
            lostCount += Math.floor(Math.random() * 3) - 1;
            foundCount += Math.floor(Math.random() * 3) - 1;
            
            if(lostCount < 0) lostCount = 0;
            if(foundCount < 0) foundCount = 0;
            
            document.querySelectorAll('.stat-number')[0].textContent = lostCount;
            document.querySelectorAll('.stat-number')[1].textContent = foundCount;
        }, 10000);
    </script>


    
 <!-- SOS Button -->
   <a href="login.php" class="sos-button">🚨</a>


   <script>
function toggleMenu() {
    document.getElementById("menu").classList.toggle("active");
}
</script>
</body>
</html>