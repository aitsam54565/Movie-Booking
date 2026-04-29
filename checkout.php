<?php
session_start();
include "connection.php";

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
$user_email = $is_logged_in ? $_SESSION['user_email'] : '';

$error = '';
$success = '';

// Handle checkout form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $zip = mysqli_real_escape_string($conn, $_POST['zip']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $total_amount = floatval($_POST['total_amount']);
    
    if(empty($name) || empty($email) || empty($phone) || empty($address) || empty($city) || empty($zip)){
        $error = "Please fill all required fields!";
    } else {
        // Save order to database (you can create orders table)
        $insertQuery = "INSERT INTO orders (user_id, name, email, phone, address, city, zip, payment_method, total_amount, status, created_at) 
                        VALUES ('" . ($is_logged_in ? $_SESSION['user_id'] : '0') . "', '$name', '$email', '$phone', '$address', '$city', '$zip', '$payment_method', '$total_amount', 'pending', NOW())";
        
        if(mysqli_query($conn, $insertQuery)){
            $order_id = mysqli_insert_id($conn);
            $success = "Order placed successfully! Your Order ID is: #" . str_pad($order_id, 6, '0', STR_PAD_LEFT);
            // Clear cart/session data
            $_POST = array();
        } else {
            $error = "Failed to place order. Please try again.";
        }
    }
}

// Get cart items (for demo, using session cart)
$cart_items = [
    ['id' => 1, 'title' => 'The Dark Knight', 'price' => 150, 'quantity' => 2, 'image' => 'movie1.jpg'],
    ['id' => 2, 'title' => 'Inception', 'price' => 150, 'quantity' => 1, 'image' => 'movie2.jpg'],
    ['id' => 3, 'title' => 'Interstellar', 'price' => 150, 'quantity' => 3, 'image' => 'movie3.jpg']
];

$subtotal = 0;
foreach($cart_items as $item){
    $subtotal += $item['price'] * $item['quantity'];
}
$shipping = 50;
$tax = $subtotal * 0.05;
$total = $subtotal + $shipping + $tax;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title>Checkout - JETFLIX</title>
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

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #0a0a0a;
    color: #fff;
    overflow-x: hidden;
}

/* ========== NAVBAR - FULLY RESPONSIVE ========== */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 60px;
    background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.1));
    height: 70px;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1000;
    backdrop-filter: blur(8px);
    transition: all 0.3s ease;
}

.logo {
    color: white;
    font-size: 26px;
    font-weight: bold;
}

.logo .s {
    color: #e50914;
    font-size: 42px;
    margin-right: 5px;
    font-weight: 800;
}

.menu {
    display: flex;
    list-style: none;
    gap: 38px;
    transition: all 0.3s ease;
}

.menu li {
    position: relative;
}

.menu a {
    color: white;
    text-decoration: none;
    font-weight: 500;
    font-size: 16px;
    transition: 0.2s;
    padding: 10px 0;
    display: inline-block;
}

.menu a:hover,
.menu a.active {
    color: #e50914;
}

.dropdown-menu {
    position: absolute;
    top: 45px;
    left: 0;
    background: #111;
    list-style: none;
    padding: 10px 0;
    opacity: 0;
    visibility: hidden;
    min-width: 200px;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    z-index: 300;
    transition: all 0.3s ease;
    transform: translateY(10px);
}

.dropdown:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-menu li a {
    display: block;
    padding: 10px 20px;
    color: #ddd;
    font-size: 14px;
    transition: 0.2s;
}

.dropdown-menu li:hover {
    background: #e50914;
}

.dropdown-menu li:hover a {
    color: white;
}

/* Mobile Menu Button */
.menu-toggle {
    display: none;
    font-size: 24px;
    cursor: pointer;
    color: white;
    background: none;
    border: none;
    z-index: 1001;
}

/* User Menu Styles */
.user-menu {
    position: relative;
    display: inline-block;
}

.user-profile {
    background: #e50914;
    color: white;
    padding: 10px 24px;
    border-radius: 10px;
    font-weight: 600;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.user-profile:hover {
    background: #b80710;
    transform: scale(1.02);
}

.user-dropdown {
    position: absolute;
    top: 50px;
    right: 0;
    background: #111;
    width: 350px;
    height: 120px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    z-index: 300;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    border: 1px solid rgba(229,9,20,0.3);
}

.user-menu:hover .user-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.user-info {
    padding: 15px 20px;
    color: #ddd;
    font-size: 14px;
    border-bottom: 1px solid #222;
    display: flex;
    align-items: center;
    gap: 10px;
}

.user-info i {
    color: #e50914;
    font-size: 16px;
}

.dropdown-divider {
    height: 1px;
    background: #222;
    margin: 0;
}

.logout-btn {
    margin-top:10px;
    margin-left:20px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 20px;
    color: #ddd;
    text-decoration: none;
    transition: 0.2s;
    font-size: 14px;
}

.logout-btn:hover {
    background: #e50914;
    color: white;
    border-radius: 0 0 12px 12px;
}

.logout-btn i {
    font-size: 14px;
}

.signup a {
    background: #e50914;
    color: white;
    padding: 10px 24px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.signup a:hover {
    background: #b80710;
    transform: scale(1.02);
}

/* Responsive Navbar */
@media (max-width: 1024px) {
    .navbar {
        padding: 15px 40px;
    }
    .menu {
        gap: 25px;
    }
}
@media (max-width: 768px) {
    .navbar {
        padding: 12px 20px;
        height: 60px;
    }
    .menu-toggle {
        display: block;
    }
    .menu {
        position: fixed;
        top: 60px;
        left: -100%;
        width: 100%;
        background: #111;
        flex-direction: column;
        gap: 0;
        padding: 20px;
        transition: left 0.3s ease;
        z-index: 999;
        border-top: 1px solid #e50914;
        max-height: calc(100vh - 60px);
        overflow-y: auto;
    }
    .menu.active {
        left: 0;
    }
    .menu li {
        width: 100%;
        text-align: center;
    }
    .menu a {
        display: block;
        padding: 12px;
        font-size: 16px;
    }
    .dropdown-menu {
        position: static;
        opacity: 1;
        visibility: visible;
        transform: none;
        background: #1a1a1a;
        margin-top: 5px;
        display: none;
        width: 100%;
        text-align: center;
    }
    .dropdown.active .dropdown-menu {
        display: block;
    }
    .dropdown-menu li {
        padding: 8px;
    }
    .signup a {
        padding: 6px 16px;
        font-size: 12px;
    }
    .user-profile {
        padding: 6px 16px;
        font-size: 12px;
    }
    .user-dropdown {
        right: -10px;
        width: 180px;
    }
}

/* ========== CHECKOUT BANNER ========== */
.checkout-banner {
    position: relative;
    width: 100%;
    height: 300px;
    overflow: hidden;
    margin-top: 70px;
}
.checkout-banner::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('./01.webp') center/cover;
    opacity: 0.6;
    z-index: 0;
}
.banner-content {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    height: 100%;
    text-align: center;
    padding: 0 20px;
}
.banner-content h1 {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 15px;
    text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
    color: white;
}
.banner-content h1 i {
    margin-right: 15px;
}
.banner-content p {
    font-size: 18px;
    color: #f0f0f0;
    max-width: 600px;
}

/* Responsive Banner */
@media (max-width: 768px) {
    .checkout-banner {
        height: 200px;
        margin-top: 60px;
    }
    .banner-content h1 {
        font-size: 28px;
    }
    .banner-content p {
        font-size: 14px;
    }
}
@media (max-width: 480px) {
    .checkout-banner {
        height: 180px;
    }
    .banner-content h1 {
        font-size: 24px;
    }
}

/* ========== CHECKOUT SECTION ========== */
.checkout-section {
    max-width: 1300px;
    margin: 0 auto;
    padding: 60px 20px;
}
.checkout-grid {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 40px;
}

/* Responsive Grid */
@media (max-width: 1024px) {
    .checkout-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    .order-summary {
        position: static;
    }
}

/* Billing Form */
.billing-form {
    background: #111;
    padding: 30px;
    border-radius: 20px;
    border: 1px solid #222;
}
.billing-form h2 {
    color: #e50914;
    margin-bottom: 25px;
    font-size: 24px;
}
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}
.form-group {
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #ddd;
    font-size: 14px;
    font-weight: 500;
}
.form-group label i {
    margin-right: 8px;
    color: #e50914;
}
.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 12px 15px;
    background: #222;
    border: 1px solid #333;
    border-radius: 10px;
    color: white;
    font-size: 14px;
    transition: 0.3s;
}
.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    outline: none;
    border-color: #e50914;
    box-shadow: 0 0 0 3px rgba(229,9,20,0.2);
}
.form-group textarea {
    resize: vertical;
    min-height: 80px;
}

/* Responsive Form */
@media (max-width: 768px) {
    .billing-form {
        padding: 20px;
    }
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
    .billing-form h2 {
        font-size: 20px;
    }
}

/* Order Summary */
.order-summary {
    background: #111;
    padding: 30px;
    border-radius: 20px;
    border: 1px solid #222;
    position: sticky;
    top: 100px;
    height: fit-content;
}
.order-summary h2 {
    color: #e50914;
    margin-bottom: 20px;
    font-size: 24px;
}
.cart-items {
    max-height: 300px;
    overflow-y: auto;
    margin-bottom: 20px;
}
.cart-item {
    display: flex;
    gap: 15px;
    padding: 12px 0;
    border-bottom: 1px solid #222;
}
.cart-item-img {
    width: 60px;
    height: 80px;
    background: #222;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
}
.cart-item-img i {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    color: #e50914;
}
.cart-item-details {
    flex: 1;
}
.cart-item-details h4 {
    font-size: 14px;
    margin-bottom: 5px;
}
.cart-item-details p {
    font-size: 12px;
    color: #888;
}
.cart-item-price {
    text-align: right;
}
.cart-item-price .price {
    color: #e50914;
    font-weight: 600;
}
.summary-details {
    margin: 20px 0;
    padding-top: 15px;
    border-top: 1px solid #222;
}
.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    color: #aaa;
    font-size: 14px;
}
.summary-row.total {
    border-top: 1px solid #333;
    margin-top: 10px;
    padding-top: 15px;
    font-size: 18px;
    font-weight: 700;
    color: #e50914;
}
.place-order-btn {
    width: 100%;
    background: linear-gradient(135deg, #e50914, #b80710);
    border: none;
    padding: 15px;
    border-radius: 50px;
    color: white;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 20px;
}
.place-order-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(229,9,20,0.4);
}

/* Responsive Order Summary */
@media (max-width: 768px) {
    .order-summary {
        padding: 20px;
    }
    .order-summary h2 {
        font-size: 20px;
    }
    .cart-item {
        gap: 10px;
    }
    .cart-item-img {
        width: 50px;
        height: 65px;
    }
    .cart-item-details h4 {
        font-size: 12px;
    }
    .cart-item-price .price {
        font-size: 12px;
    }
    .summary-row {
        font-size: 12px;
    }
    .summary-row.total {
        font-size: 16px;
    }
}

/* Payment Methods */
.payment-methods {
    margin-top: 20px;
}
.payment-option {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: #1a1a1a;
    border-radius: 10px;
    margin-bottom: 10px;
    cursor: pointer;
    border: 1px solid #333;
    transition: 0.3s;
}
.payment-option:hover {
    border-color: #e50914;
}
.payment-option input {
    width: auto;
    margin: 0;
}
.payment-option label {
    flex: 1;
    cursor: pointer;
    margin: 0;
}
.payment-option i {
    font-size: 24px;
    color: #e50914;
}

/* Alert Messages */
.alert {
    padding: 12px 15px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 14px;
    animation: slideIn 0.3s ease;
}
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.alert-success {
    background: rgba(76, 175, 80, 0.2);
    border: 1px solid #4caf50;
    color: #4caf50;
}
.alert-error {
    background: rgba(244, 67, 54, 0.2);
    border: 1px solid #f44336;
    color: #f44336;
}

/* ========== FOOTER ========== */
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
.payment-methods-icons {
    display: flex;
    gap: 15px;
    font-size: 24px;
    color: #666;
}
.payment-methods-icons i {
    transition: 0.3s;
    cursor: pointer;
}
.payment-methods-icons i:hover {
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

<!-- ========== NAVBAR ========== -->
<nav class="navbar" id="navbar">
    <div class="logo"><span class="s">J</span>ETFLIX</div>
    <div class="menu-toggle" id="menuToggle">
        <i class="fa fa-bars"></i>
    </div>
    <ul class="menu" id="menu">
        <li><a href="index.php">Home</a></li>
        <li><a href="movies.php">Movies</a></li>
        <li class="dropdown">
            <a href="#">Pages <i class="fa fa-caret-down"></i></a>
            <ul class="dropdown-menu">
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="#">Blog <i class="fa fa-caret-down"></i></a>
            <ul class="dropdown-menu">
                <li><a href="blog_listing.php">Blog Listing</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="#" class="active">My Bookings <i class="fa fa-caret-down"></i></a>
            <ul class="dropdown-menu">
                <li><a href="checkout.php" class="active">Checkout</a></li>
                <li><a href="order_booking.php">Order Booking</a></li>
            </ul>
        </li>
    </ul>
    <div class="signup">
        <?php if($is_logged_in): ?>
        <div class="user-menu">
            <div class="user-profile">
                <i class="fa fa-user-circle"></i> <?php echo htmlspecialchars($user_name); ?>
                <i class="fa fa-caret-down"></i>
            </div>
            <div class="user-dropdown">
                <div class="user-info">
                    <i class="fa fa-envelope"></i> <?php echo htmlspecialchars($user_email); ?>
                </div>
                <div class="dropdown-divider"></div>
                <a href="logout.php" class="logout-btn">
                    <i class="fa fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        <?php else: ?>
        <a href="login.php"><i class="fa fa-user"></i> Signup</a>
        <?php endif; ?>
    </div>
</nav>

<!-- ========== CHECKOUT BANNER ========== -->
<div class="checkout-banner">
    <div class="banner-content">
        <h1><i class="fa-solid fa-credit-card"></i> Checkout</h1>
        <p>Complete your purchase and enjoy your movies</p>
    </div>
</div>

<!-- ========== CHECKOUT SECTION ========== -->
<div class="checkout-section">
    <?php if($success): ?>
    <div class="alert alert-success">
        <i class="fa fa-check-circle"></i> <?php echo $success; ?>
        <div style="margin-top: 10px;">
            <a href="order_booking.php" style="color: #4caf50;">View My Orders</a> | 
            <a href="movies.php" style="color: #4caf50;">Continue Shopping</a>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if($error): ?>
    <div class="alert alert-error">
        <i class="fa fa-exclamation-circle"></i> <?php echo $error; ?>
    </div>
    <?php endif; ?>
    
    <div class="checkout-grid">
        <!-- Billing Form -->
        <div class="billing-form">
            <h2><i class="fa fa-user"></i> Billing Details</h2>
            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fa fa-user"></i> Full Name *</label>
                        <input type="text" name="name" value="<?php echo $is_logged_in ? htmlspecialchars($user_name) : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fa fa-envelope"></i> Email Address *</label>
                        <input type="email" name="email" value="<?php echo $is_logged_in ? htmlspecialchars($user_email) : ''; ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fa fa-phone"></i> Phone Number *</label>
                        <input type="tel" name="phone" placeholder="+1 234 567 890" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fa fa-map-marker-alt"></i> Address *</label>
                        <input type="text" name="address" placeholder="Street Address" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fa fa-city"></i> City *</label>
                        <input type="text" name="city" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fa fa-mail-bulk"></i> ZIP Code *</label>
                        <input type="text" name="zip" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label><i class="fa fa-note-sticky"></i> Order Notes (Optional)</label>
                    <textarea name="notes" placeholder="Special instructions for delivery..."></textarea>
                </div>
                
                <h2 style="margin-top: 20px;"><i class="fa fa-credit-card"></i> Payment Method</h2>
                <div class="payment-methods">
                    <div class="payment-option">
                        <input type="radio" name="payment_method" value="credit_card" id="credit_card" checked>
                        <i class="fab fa-cc-visa"></i>
                        <label for="credit_card">Credit Card (Visa/Mastercard)</label>
                    </div>
                    <div class="payment-option">
                        <input type="radio" name="payment_method" value="paypal" id="paypal">
                        <i class="fab fa-paypal"></i>
                        <label for="paypal">PayPal</label>
                    </div>
                    <div class="payment-option">
                        <input type="radio" name="payment_method" value="cash" id="cash">
                        <i class="fa fa-money-bill-wave"></i>
                        <label for="cash">Cash on Delivery</label>
                    </div>
                </div>
                
                <input type="hidden" name="total_amount" value="<?php echo $total; ?>">
                
                <button type="submit" class="place-order-btn">
                    <i class="fa fa-check-circle"></i> Place Order
                </button>
            </form>
        </div>
        
        <!-- Order Summary -->
        <div class="order-summary">
            <h2><i class="fa fa-shopping-cart"></i> Your Order</h2>
            <div class="cart-items">
                <?php foreach($cart_items as $item): ?>
                <div class="cart-item">
                    <div class="cart-item-img">
                        <i class="fa-solid fa-film"></i>
                    </div>
                    <div class="cart-item-details">
                        <h4><?php echo $item['title']; ?></h4>
                        <p>Quantity: <?php echo $item['quantity']; ?></p>
                    </div>
                    <div class="cart-item-price">
                        <div class="price">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="summary-details">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>₹<?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span>₹<?php echo number_format($shipping, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Tax (5%)</span>
                    <span>₹<?php echo number_format($tax, 2); ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span>₹<?php echo number_format($total, 2); ?></span>
                </div>
            </div>
            
            <div class="payment-methods-icons">
                <i class="fab fa-cc-visa"></i>
                <i class="fab fa-cc-mastercard"></i>
                <i class="fab fa-cc-amex"></i>
                <i class="fab fa-cc-paypal"></i>
            </div>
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
                <div class="payment-methods-icons">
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