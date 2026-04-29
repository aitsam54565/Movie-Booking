<?php
session_start();
include "connection.php";

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? $_SESSION['user_id'] : 0;
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
$user_email = $is_logged_in ? $_SESSION['user_email'] : '';

// Fetch movie ticket bookings (from bookings table)
if($is_logged_in){
    $bookingsQuery = "SELECT b.*, m.title as movie_title 
                      FROM bookings b 
                      LEFT JOIN movies m ON b.movie_id = m.id 
                      WHERE b.email = '$user_email' 
                      ORDER BY b.created_at DESC";
} else {
    $bookingsQuery = "SELECT b.*, m.title as movie_title 
                      FROM bookings b 
                      LEFT JOIN movies m ON b.movie_id = m.id 
                      ORDER BY b.created_at DESC LIMIT 10";
}
$bookingsResult = mysqli_query($conn, $bookingsQuery);
$total_bookings = mysqli_num_rows($bookingsResult);

// Fetch checkout orders (from orders table)
if($is_logged_in){
    $ordersQuery = "SELECT * FROM orders WHERE email = '$user_email' ORDER BY created_at DESC";
} else {
    $ordersQuery = "SELECT * FROM orders ORDER BY created_at DESC LIMIT 10";
}
$ordersResult = mysqli_query($conn, $ordersQuery);
$total_orders = mysqli_num_rows($ordersResult);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title>My Orders - JETFLIX</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ===== LOADER ===== */
#loader-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #000;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    z-index: 9999;
}
.loader-logo img {
    animation: logoPulse 1.5s infinite;
    height: 150px;
    width: 150px;
}
.loader-text {
    display: flex;
    gap: 5px;
    font-size: 30px;
    font-weight: bold;
    color: white;
    margin-top: 20px;
}
.loader-text span {
    opacity: 0;
    animation: letterFade 1.2s forwards;
    color: #E50914;
}
.loader-text span:nth-child(1) { animation-delay: 0s; }
.loader-text span:nth-child(2) { animation-delay: 0.2s; }
.loader-text span:nth-child(3) { animation-delay: 0.4s; }
.loader-text span:nth-child(4) { animation-delay: 0.6s; }
.loader-text span:nth-child(5) { animation-delay: 0.8s; }
.loader-text span:nth-child(6) { animation-delay: 1s; }
.loader-text span:nth-child(7) { animation-delay: 1.2s; }
@keyframes logoPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}
@keyframes letterFade {
    0% { opacity: 0; transform: translateY(20px); }
    50% { opacity: 1; transform: translateY(0); }
    100% { opacity: 1; transform: translateY(0); }
}

/* Page Content - Initially hidden */
#page-content {
    display: none;
}

*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#0a0a0a;color:#fff;overflow-x:hidden;}

/* Navbar Styles - FULLY RESPONSIVE */
.navbar{display:flex;justify-content:space-between;align-items:center;padding:15px 60px;background:linear-gradient(to bottom,rgba(0,0,0,0.2),rgba(0,0,0,0.1));height:70px;position:fixed;top:0;left:0;width:100%;z-index:1000;backdrop-filter:blur(8px);transition:all 0.3s ease;}
.logo{color:white;font-size:26px;font-weight:bold;}
.logo .s{color:#e50914;font-size:42px;margin-right:5px;}
.menu{display:flex;list-style:none;gap:38px;transition:all 0.3s ease;}
.menu li{position:relative;}
.menu a{color:white;text-decoration:none;font-weight:500;font-size:16px;transition:0.2s;padding:10px 0;display:inline-block;}
.menu a:hover,.menu a.active{color:#e50914;}
.dropdown-menu{position:absolute;top:45px;left:0;background:#111;list-style:none;padding:10px 0;opacity:0;visibility:hidden;min-width:200px;border-radius:8px;z-index:300;transition:all 0.3s ease;transform:translateY(10px);}
.dropdown:hover .dropdown-menu{opacity:1;visibility:visible;transform:translateY(0);}
.dropdown-menu li a{display:block;padding:10px 20px;color:#ddd;font-size:14px;}
.dropdown-menu li:hover{background:#e50914;}
.dropdown-menu li:hover a{color:white;}

/* Mobile Menu Button */
.menu-toggle{display:none;font-size:24px;cursor:pointer;color:white;background:none;border:none;z-index:1001;}

/* User Menu */
.user-menu{position:relative;display:inline-block;}
.user-profile{background:#e50914;color:white;padding:10px 24px;border-radius:10px;font-weight:600;display:inline-flex;align-items:center;gap:8px;cursor:pointer;}
.user-profile:hover{background:#b80710;transform:scale(1.02);}
.user-dropdown{position:absolute;top:50px;right:0;background:#111;width:350px; height:120px; border-radius:12px;opacity:0;visibility:hidden;transform:translateY(-10px);transition:all 0.3s ease;border:1px solid rgba(229,9,20,0.3);}
.user-menu:hover .user-dropdown{opacity:1;visibility:visible;transform:translateY(0);}
.user-info{padding:15px 20px;color:#ddd;border-bottom:1px solid #222;display:flex;align-items:center;gap:10px;}
.user-info i{color:#e50914;}
.logout-btn{ margin-top:10px; margin-left:20px;display:flex;align-items:center;gap:10px;padding:12px 20px;color:#ddd;text-decoration:none;}
.logout-btn:hover{background:#e50914;color:white;border-radius:0 0 12px 12px;}
.signup a{background:#e50914;color:white;padding:10px 24px;border-radius:10px;text-decoration:none;font-weight:600;display:inline-flex;align-items:center;gap:8px;}
.signup a:hover{background:#b80710;transform:scale(1.02);}

/* Responsive Navbar */
@media (max-width: 1024px) {
    .navbar{padding:15px 40px;}
    .menu{gap:25px;}
}
@media (max-width: 768px) {
    .navbar{padding:12px 20px;height:60px;}
    .menu-toggle{display:block;}
    .menu{position:fixed;top:60px;left:-100%;width:100%;background:#111;flex-direction:column;gap:0;padding:20px;transition:left 0.3s ease;z-index:999;border-top:1px solid #e50914;max-height:calc(100vh - 60px);overflow-y:auto;}
    .menu.active{left:0;}
    .menu li{width:100%;text-align:center;}
    .menu a{display:block;padding:12px;font-size:16px;}
    .dropdown-menu{position:static;opacity:1;visibility:visible;transform:none;background:#1a1a1a;margin-top:5px;display:none;width:100%;text-align:center;}
    .dropdown.active .dropdown-menu{display:block;}
    .dropdown-menu li{padding:8px;}
    .signup a{padding:6px 16px;font-size:12px;}
    .user-profile{padding:6px 16px;font-size:12px;}
    .user-dropdown{right:-10px;width:180px;}
}

/* Banner */
.orders-banner{position:relative;width:100%;height:300px;margin-top:70px;}
.orders-banner::before{content:"";position:absolute;top:0;left:0;width:100%;height:100%;background:url('./01.webp') center/cover;opacity:0.6;}
.banner-content{position:relative;display:flex;flex-direction:column;justify-content:center;align-items:center;height:100%;text-align:center;padding:0 20px;}
.banner-content h1{font-size:48px;font-weight:800;color:white;}
.banner-content p{font-size:18px;color:#f0f0f0;}

/* Responsive Banner */
@media (max-width: 768px) {
    .orders-banner{height:200px;margin-top:60px;}
    .banner-content h1{font-size:28px;}
    .banner-content p{font-size:14px;}
}
@media (max-width: 480px) {
    .orders-banner{height:180px;}
    .banner-content h1{font-size:24px;}
}

/* Tabs */
.tabs{display:flex;gap:10px;margin-bottom:30px;border-bottom:2px solid #333;justify-content:center;flex-wrap:wrap;}
.tab-btn{background:transparent;border:none;padding:12px 30px;font-size:16px;font-weight:600;color:#888;cursor:pointer;transition:0.3s;}
.tab-btn.active{color:#e50914;border-bottom:2px solid #e50914;margin-bottom:-2px;}
.tab-content{display:none;}
.tab-content.active{display:block;}

/* Responsive Tabs */
@media (max-width: 768px) {
    .tabs{gap:8px;}
    .tab-btn{padding:8px 16px;font-size:14px;}
}
@media (max-width: 480px) {
    .tab-btn{padding:6px 12px;font-size:12px;}
}

/* Orders Section */
.orders-section{max-width:1300px;margin:0 auto;padding:60px 20px;}
.orders-table{background:#111;border-radius:16px;overflow-x:auto;border:1px solid #222;}
table{width:100%;border-collapse:collapse;}
th,td{padding:15px;text-align:left;border-bottom:1px solid #222;}
th{background:#1a1a1a;color:#e50914;}
tr:hover{background:#1a1a1a;}
.status-badge{padding:5px 12px;border-radius:20px;font-size:12px;font-weight:600;display:inline-block;}
.status-pending{background:#ff9800;color:#000;}
.status-accepted{background:#4caf50;color:white;}
.status-processing{background:#2196f3;color:white;}
.status-completed{background:#4caf50;color:white;}
.status-cancelled{background:#f44336;color:white;}
.no-orders{text-align:center;padding:60px;color:#888;}
.no-orders i{font-size:64px;margin-bottom:15px;color:#444;}

/* Responsive Table */
@media (max-width: 768px) {
    .orders-section{padding:40px 15px;}
    th,td{padding:10px;font-size:12px;}
    .no-orders{padding:30px;}
    .no-orders i{font-size:48px;}
    .no-orders a{padding:8px 20px;font-size:12px;}
}
@media (max-width: 480px) {
    .orders-section{padding:30px 12px;}
    th,td{padding:8px;font-size:11px;}
    .status-badge{padding:3px 8px;font-size:10px;}
}

/* Footer */
.footer {
    background: linear-gradient(135deg, #0a0a0a 0%, #000000 100%);
    color: #fff;
    padding: 60px 0 0 0;
    margin-top: 50px;
    border-top: 1px solid rgba(229, 9, 20, 0.3);
    position: relative;
}
.footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #e50914, #ff6b6b, #e50914);
}
.footer-container {
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 20px;
}
.footer-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
    margin-bottom: 50px;
}
.footer-col h3 {
    color: #e50914;
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 25px;
    position: relative;
    padding-bottom: 12px;
}
.footer-col h3::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 50px;
    height: 3px;
    background: #e50914;
    border-radius: 2px;
}
.footer-col p {
    color: #aaa;
    line-height: 1.6;
    margin-bottom: 20px;
    font-size: 14px;
}
.footer-logo h2 {
    font-size: 32px;
    font-weight: 800;
    margin-bottom: 15px;
}
.footer-logo .s {
    color: #e50914;
    font-size: 42px;
}
.footer-logo span {
    color: #e50914;
}
.social-links {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}
.social-links a {
    width: 40px;
    height: 40px;
    background: #1a1a1a;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 18px;
    transition: all 0.3s;
    text-decoration: none;
}
.social-links a:hover {
    background: #e50914;
    transform: translateY(-3px);
}
.footer-col ul {
    list-style: none;
}
.footer-col ul li {
    margin-bottom: 12px;
}
.footer-col ul li a {
    color: #aaa;
    text-decoration: none;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
}
.footer-col ul li a i {
    font-size: 12px;
    transition: 0.3s;
}
.footer-col ul li a:hover {
    color: #e50914;
    padding-left: 5px;
}
.footer-col ul li a:hover i {
    transform: translateX(3px);
}
.newsletter-text {
    font-size: 14px;
    margin-bottom: 15px;
}
.newsletter-form {
    display: flex;
    gap: 10px;
    margin-bottom: 25px;
}
.newsletter-form input {
    flex: 1;
    padding: 12px 15px;
    background: #1a1a1a;
    border: 1px solid #333;
    border-radius: 30px;
    color: white;
    font-size: 14px;
    transition: 0.3s;
}
.newsletter-form input:focus {
    outline: none;
    border-color: #e50914;
}
.newsletter-form button {
    width: 45px;
    height: 45px;
    background: #e50914;
    border: none;
    border-radius: 50%;
    color: white;
    cursor: pointer;
    transition: 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.newsletter-form button:hover {
    background: #b80710;
    transform: scale(1.05);
}
.app-download h3 {
    margin-bottom: 15px;
    font-size: 18px;
}
.app-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}
.app-buttons a {
    display: inline-block;
    transition: 0.3s;
}
.app-buttons a:hover {
    transform: translateY(-3px);
}
.app-buttons img {
    height: 40px;
    width: auto;
}
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding: 20px 0;
    margin-top: 20px;
}
.footer-bottom-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}
.footer-bottom p {
    color: #888;
    font-size: 13px;
}
.footer-bottom p i {
    color: #e50914;
}
.payment-methods {
    display: flex;
    gap: 15px;
    font-size: 24px;
    color: #666;
}
.payment-methods i {
    transition: 0.3s;
    cursor: pointer;
}
.payment-methods i:hover {
    color: #e50914;
    transform: scale(1.1);
}

/* Responsive Footer */
@media (max-width: 768px) {
    .footer {
        padding: 40px 0 0 0;
    }
    .footer-row {
        gap: 30px;
    }
    .footer-bottom-content {
        flex-direction: column;
        text-align: center;
    }
    .footer-col h3::after {
        left: 50%;
        transform: translateX(-50%);
    }
    .footer-col {
        text-align: center;
    }
    .social-links {
        justify-content: center;
    }
    .newsletter-form {
        max-width: 300px;
        margin: 0 auto 25px auto;
    }
    .app-buttons {
        justify-content: center;
    }
}
</style>
</head>
<body>

<!-- ========== LOADER ========== -->
<div id="loader-wrapper">
    <div class="loader-logo"><img src="./3D icon.png" alt="Logo"></div>
    <div class="loader-text">
        <span>J</span><span>E</span><span>T</span>
        <span>F</span><span>L</span><span>I</span><span>X</span>
    </div>
</div>

<!-- ========== PAGE CONTENT ========== -->
<div id="page-content">

<!-- Navbar -->
<nav class="navbar" id="navbar">
    <div class="logo"><span class="s">J</span>ETFLIX</div>
    <div class="menu-toggle" id="menuToggle">
        <i class="fa fa-bars"></i>
    </div>
    <ul class="menu" id="menu">
        <li><a href="index.php">Home</a></li>
        <li><a href="movies.php">Movies</a></li>
        <li class="dropdown"><a href="#">Pages <i class="fa fa-caret-down"></i></a>
            <ul class="dropdown-menu"><li><a href="about.php">About Us</a></li><li><a href="contact.php">Contact</a></li></ul>
        </li>
        <li class="dropdown"><a href="#">Blog <i class="fa fa-caret-down"></i></a>
            <ul class="dropdown-menu"><li><a href="blog_listing.php">Blog Listing</a></li></ul>
        </li>
        <li class="dropdown"><a href="#" class="active">My Bookings <i class="fa fa-caret-down"></i></a>
            <ul class="dropdown-menu"><li><a href="checkout.php">Checkout</a></li><li><a href="order_booking.php" class="active">Order Booking</a></li></ul>
        </li>
    </ul>
    <div class="signup">
        <?php if($is_logged_in): ?>
        <div class="user-menu">
            <div class="user-profile"><i class="fa fa-user-circle"></i> <?php echo $user_name; ?> <i class="fa fa-caret-down"></i></div>
            <div class="user-dropdown">
                <div class="user-info"><i class="fa fa-envelope"></i> <?php echo $user_email; ?></div>
                <div class="dropdown-divider"></div>
                <a href="logout.php" class="logout-btn"><i class="fa fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <?php else: ?>
        <a href="login.php"><i class="fa fa-user"></i> Signup</a>
        <?php endif; ?>
    </div>
</nav>

<!-- Banner -->
<div class="orders-banner">
    <div class="banner-content">
        <h1><i class="fa fa-shopping-bag"></i> My Orders & Bookings</h1>
        <p>Track and manage your movie ticket bookings and orders</p>
    </div>
</div>

<!-- Orders Section -->
<div class="orders-section">
    
    <!-- Tabs -->
    <div class="tabs">
        <button class="tab-btn active" data-tab="movie-bookings">🎬 Movie Ticket Bookings</button>
        <button class="tab-btn" data-tab="checkout-orders">🛒 Checkout Orders</button>
    </div>
    
    <!-- Movie Ticket Bookings Tab -->
    <div class="tab-content active" id="movie-bookings">
        <div class="orders-table">
            表
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Movie</th>
                        <th>Show Time</th>
                        <th>Tickets</th>
                        <th>Seats</th>
                        <th>Total Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($bookingsResult) > 0): ?>
                        <?php while($booking = mysqli_fetch_assoc($bookingsResult)): 
                            $statusClass = '';
                            switch($booking['status']){
                                case 'pending': $statusClass = 'status-pending'; break;
                                case 'accepted': $statusClass = 'status-accepted'; break;
                                case 'cancelled': $statusClass = 'status-cancelled'; break;
                            }
                        ?>
                        <tr>
                            <td>#<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></td>
                            <td><strong><?php echo htmlspecialchars($booking['movie_title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($booking['showtime']); ?></td>
                            <td><?php echo $booking['tickets']; ?></td>
                            <td><?php echo htmlspecialchars($booking['seats']); ?></td>
                            <td>₹<?php echo number_format($booking['total_amount'], 2); ?></td>
                            <td><?php echo date('M d, Y', strtotime($booking['created_at'])); ?></td>
                            <td>
                                <span class="status-badge <?php echo $statusClass; ?>">
                                    <?php echo ucfirst($booking['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="no-orders">
                                <i class="fa fa-ticket"></i>
                                <p>No movie ticket bookings found</p>
                                <a href="movies.php" style="display:inline-block; margin-top:15px; background:#e50914; color:white; padding:10px 25px; border-radius:30px; text-decoration:none;">Book Movies</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Checkout Orders Tab -->
    <div class="tab-content" id="checkout-orders">
        <div class="orders-table">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Total Amount</th>
                        <th>Payment Method</th>
                        <th>Address</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($ordersResult) > 0): ?>
                        <?php while($order = mysqli_fetch_assoc($ordersResult)): 
                            $statusClass = '';
                            switch($order['status']){
                                case 'pending': $statusClass = 'status-pending'; break;
                                case 'processing': $statusClass = 'status-processing'; break;
                                case 'completed': $statusClass = 'status-completed'; break;
                                case 'cancelled': $statusClass = 'status-cancelled'; break;
                            }
                        ?>
                        <tr>
                            <td>#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                            <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></td>
                            <td><?php echo htmlspecialchars($order['address']); ?>, <?php echo htmlspecialchars($order['city']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            <td>
                                <span class="status-badge <?php echo $statusClass; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="no-orders">
                                <i class="fa fa-shopping-cart"></i>
                                <p>No checkout orders found</p>
                                <a href="movies.php" style="display:inline-block; margin-top:15px; background:#e50914; color:white; padding:10px 25px; border-radius:30px; text-decoration:none;">Shop Now</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ========== FOOTER SECTION ========== -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-row">
            <div class="footer-col">
                <div class="footer-logo">
                    <h2><span class="s">J</span>ETFLIX</h2>
                    <p>Your ultimate destination for unlimited entertainment. Stream the latest movies, TV shows, and exclusive content in stunning quality.</p>
                </div>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php"><i class="fa-solid fa-angle-right"></i> Home</a></li>
                    <li><a href="movies.php"><i class="fa-solid fa-angle-right"></i> Movies</a></li>
                    <li><a href="about.php"><i class="fa-solid fa-angle-right"></i> About Us</a></li>
                    <li><a href="contact.php"><i class="fa-solid fa-angle-right"></i> Contact Us</a></li>
                    <li><a href="blog_listing.php"><i class="fa-solid fa-angle-right"></i> Blog</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>My Bookings</h3>
                <ul>
                    <li><a href="checkout.php"><i class="fa-solid fa-angle-right"></i> Checkout</a></li>
                    <li><a href="order_booking.php"><i class="fa-solid fa-angle-right"></i> Order Booking</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Newsletter</h3>
                <p class="newsletter-text">Subscribe to get latest updates about new movies and exclusive offers.</p>
                <form class="newsletter-form" id="newsletterForm">
                    <input type="email" placeholder="Your email address" required>
                    <button type="submit"><i class="fa-solid fa-paper-plane"></i></button>
                </form>
                
                <div class="app-download">
                    <h3>Download App</h3>
                    <div class="app-buttons">
                        <a href="#"><img src="../admin/Upload_Images/google-play.png" alt="Google Play"></a>
                        <a href="#"><img src="../admin/Upload_Images/app-store.png" alt="App Store"></a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <p>&copy; 2024 JETFLIX. All rights reserved. | Designed with <i class="fa-solid fa-heart" style="color: #e50914;"></i> for movie lovers</p>
                <div class="payment-methods">
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-amex"></i>
                    <i class="fab fa-cc-paypal"></i>
                </div>
            </div>
        </div>
    </div>
</footer>

</div>

<script>
// ========== LOADER LOGIC ==========
window.addEventListener("load", function(){
    const loader = document.getElementById("loader-wrapper");
    const content = document.getElementById("page-content");
    setTimeout(()=>{
        loader.style.transition = "opacity 1s";
        loader.style.opacity = 0;
        setTimeout(()=>{
            loader.style.display = "none";
            content.style.display = "block";
        }, 1000);
    }, 2500);
});

// ========== MOBILE MENU TOGGLE ==========
const menuToggle = document.getElementById('menuToggle');
const menu = document.getElementById('menu');
const dropdowns = document.querySelectorAll('.dropdown');

if(menuToggle) {
    menuToggle.addEventListener('click', function() {
        menu.classList.toggle('active');
    });
}

// Handle dropdown on mobile
dropdowns.forEach(dropdown => {
    const link = dropdown.querySelector('a');
    if(link) {
        link.addEventListener('click', function(e) {
            if(window.innerWidth <= 768) {
                e.preventDefault();
                dropdown.classList.toggle('active');
            }
        });
    }
});

// ========== TAB SWITCHING ==========
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        this.classList.add('active');
        document.getElementById(this.dataset.tab).classList.add('active');
    });
});

// Newsletter Form
document.getElementById('newsletterForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const email = this.querySelector('input[type="email"]').value;
    if(email) {
        alert('Thanks for subscribing! 🎉');
        this.reset();
    }
});
</script>
</body>
</html>