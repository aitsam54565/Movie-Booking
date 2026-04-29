<?php
session_start();
include "connection.php";

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
$user_email = $is_logged_in ? $_SESSION['user_email'] : '';

// Blog posts data
$blogs = [
    [
        'id' => 1,
        'title' => 'Top 10 Movies to Watch in 2024',
        'category' => 'Movie Reviews',
        'date' => 'March 15, 2024',
        'author' => 'John Anderson',
        'excerpt' => 'Discover the most anticipated movies of the year that you absolutely cannot miss. From action-packed blockbusters to heartwarming dramas...',
        'read_time' => '5 min read',
        'views' => '2.5k'
    ],
    [
        'id' => 2,
        'title' => 'The Future of Streaming: What to Expect',
        'category' => 'Industry News',
        'date' => 'March 12, 2024',
        'author' => 'Sarah Mitchell',
        'excerpt' => 'The streaming landscape is evolving rapidly. Learn about the latest trends and technologies shaping the future of entertainment...',
        'read_time' => '4 min read',
        'views' => '1.8k'
    ],
    [
        'id' => 3,
        'title' => 'Behind the Scenes: Making of a Blockbuster',
        'category' => 'Behind the Scenes',
        'date' => 'March 10, 2024',
        'author' => 'David Chen',
        'excerpt' => 'Ever wondered what goes into creating a Hollywood blockbuster? Take a journey behind the camera with our exclusive feature...',
        'read_time' => '8 min read',
        'views' => '3.2k'
    ],
    [
        'id' => 4,
        'title' => 'Best Action Movies of the Decade',
        'category' => 'Movie Lists',
        'date' => 'March 8, 2024',
        'author' => 'Emily Rodriguez',
        'excerpt' => 'From adrenaline-pumping car chases to epic fight scenes, these action movies have defined the last ten years of cinema...',
        'read_time' => '6 min read',
        'views' => '4.1k'
    ],
    [
        'id' => 5,
        'title' => 'Interview: Director of the Year Nominee',
        'category' => 'Interviews',
        'date' => 'March 5, 2024',
        'author' => 'Michael Brown',
        'excerpt' => 'Exclusive interview with the visionary director behind this year\'s most acclaimed film. Get insights into their creative process...',
        'read_time' => '10 min read',
        'views' => '2.9k'
    ],
    [
        'id' => 6,
        'title' => 'How to Host the Perfect Movie Night',
        'category' => 'Tips & Tricks',
        'date' => 'March 3, 2024',
        'author' => 'Lisa Wong',
        'excerpt' => 'Planning a movie night? Here are our top tips for creating the ultimate cinematic experience at home...',
        'read_time' => '4 min read',
        'views' => '1.5k'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title>Blog - JETFLIX</title>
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
    margin-top: 10px;
     margin-left: 20px;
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

/* ========== BLOG BANNER ========== */
.blog-banner {
    position: relative;
    width: 100%;
    height: 350px;
    overflow: hidden;
    margin-top: 70px;
}
.blog-banner::before {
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
    font-size: 56px;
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
    .blog-banner {
        height: 250px;
        margin-top: 60px;
    }
    .banner-content h1 {
        font-size: 32px;
    }
    .banner-content p {
        font-size: 14px;
    }
}
@media (max-width: 480px) {
    .blog-banner {
        height: 220px;
    }
    .banner-content h1 {
        font-size: 28px;
    }
}

/* ========== BLOG SECTION ========== */
.blog-section {
    max-width: 1300px;
    margin: 0 auto;
    padding: 60px 20px;
}

/* Search Bar */
.blog-search {
    margin-bottom: 40px;
    display: flex;
    justify-content: center;
}
.search-box {
    display: flex;
    gap: 10px;
    background: #111;
    padding: 5px 15px;
    border-radius: 50px;
    border: 1px solid #333;
    width: 500px;
    max-width: 100%;
}
.search-box input {
    flex: 1;
    background: transparent;
    border: none;
    padding: 12px 10px;
    color: white;
    font-size: 14px;
    outline: none;
}
.search-box button {
    background: #e50914;
    border: none;
    padding: 10px 20px;
    border-radius: 40px;
    color: white;
    cursor: pointer;
    transition: 0.3s;
}
.search-box button:hover {
    background: #b80710;
    transform: scale(1.02);
}

/* Responsive Search */
@media (max-width: 480px) {
    .search-box {
        flex-direction: column;
        background: transparent;
        padding: 0;
        width: 100%;
    }
    .search-box input {
        background: #111;
        border-radius: 50px;
        margin-bottom: 10px;
        width: 100%;
    }
    .search-box button {
        width: 100%;
    }
}

/* Categories */
.blog-categories {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    margin-bottom: 40px;
}
.category-btn {
    background: #111;
    border: 1px solid #333;
    padding: 8px 20px;
    border-radius: 30px;
    color: #ddd;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
}
.category-btn:hover,
.category-btn.active {
    background: #e50914;
    border-color: #e50914;
    color: white;
}

/* Responsive Categories */
@media (max-width: 768px) {
    .blog-categories {
        gap: 10px;
    }
    .category-btn {
        padding: 6px 14px;
        font-size: 12px;
    }
}

/* Blog Grid */
.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 30px;
}
.blog-card {
    background: #111;
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s;
    border: 1px solid #222;
    cursor: pointer;
}
.blog-card:hover {
    transform: translateY(-5px);
    border-color: #e50914;
    box-shadow: 0 10px 25px rgba(229,9,20,0.2);
}
.blog-image {
    width: 100%;
    height: 220px;
    overflow: hidden;
    position: relative;
    background: #1a1a1a;
}
.blog-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}
.blog-card:hover .blog-image img {
    transform: scale(1.05);
}
.blog-category-tag {
    position: absolute;
    top: 15px;
    left: 15px;
    background: #e50914;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    z-index: 2;
}
.blog-content {
    padding: 20px;
}
.blog-title {
    font-size: 20px;
    font-weight: 700;
    color: white;
    margin-bottom: 12px;
    line-height: 1.4;
}
.blog-title:hover {
    color: #e50914;
}
.blog-meta {
    display: flex;
    gap: 15px;
    margin-bottom: 12px;
    color: #888;
    font-size: 12px;
    flex-wrap: wrap;
}
.blog-meta i {
    margin-right: 5px;
    color: #e50914;
}
.blog-excerpt {
    color: #aaa;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 15px;
}
.blog-author {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-top: 15px;
    border-top: 1px solid #222;
}
.author-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #222;
    display: flex;
    align-items: center;
    justify-content: center;
}
.author-avatar i {
    font-size: 18px;
    color: #e50914;
}
.author-info h4 {
    font-size: 14px;
    font-weight: 600;
    color: white;
}
.author-info p {
    font-size: 11px;
    color: #888;
}

/* Responsive Blog Grid */
@media (max-width: 1024px) {
    .blog-grid {
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 25px;
    }
}
@media (max-width: 768px) {
    .blog-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    .blog-section {
        padding: 40px 20px;
    }
    .blog-image {
        height: 200px;
    }
    .blog-title {
        font-size: 18px;
    }
    .blog-excerpt {
        font-size: 13px;
    }
}
@media (max-width: 480px) {
    .blog-image {
        height: 180px;
    }
    .blog-content {
        padding: 15px;
    }
    .blog-meta {
        gap: 10px;
        font-size: 11px;
    }
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 50px;
    flex-wrap: wrap;
}
.page-btn {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #111;
    border: 1px solid #333;
    border-radius: 8px;
    color: #ddd;
    cursor: pointer;
    transition: 0.3s;
}
.page-btn:hover,
.page-btn.active {
    background: #e50914;
    border-color: #e50914;
    color: white;
}

@media (max-width: 480px) {
    .pagination {
        gap: 8px;
        margin-top: 30px;
    }
    .page-btn {
        width: 35px;
        height: 35px;
        font-size: 14px;
    }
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
            <a href="#" class="active">Blog <i class="fa fa-caret-down"></i></a>
            <ul class="dropdown-menu">
                <li><a href="blog_listing.php" class="active">Blog Listing</a></li>
            </ul>
        </li>
        <li class="dropdown">
            <a href="#">My Bookings <i class="fa fa-caret-down"></i></a>
            <ul class="dropdown-menu">
                <li><a href="checkout.php">Checkout</a></li>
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

<!-- ========== BLOG BANNER ========== -->
<div class="blog-banner">
    <div class="banner-content">
        <h1><i class="fa-solid fa-blog"></i> Our Blog</h1>
        <p>Latest news, reviews, and insights from the world of cinema</p>
    </div>
</div>

<!-- ========== BLOG SECTION ========== -->
<div class="blog-section">
    <!-- Search Bar -->
    <div class="blog-search">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search articles...">
            <button id="searchBtn"><i class="fa-solid fa-search"></i> Search</button>
        </div>
    </div>
    
    <!-- Categories -->
    <div class="blog-categories" id="categories">
        <button class="category-btn active" data-category="all">All</button>
        <button class="category-btn" data-category="Movie Reviews">Movie Reviews</button>
        <button class="category-btn" data-category="Industry News">Industry News</button>
        <button class="category-btn" data-category="Behind the Scenes">Behind the Scenes</button>
        <button class="category-btn" data-category="Movie Lists">Movie Lists</button>
        <button class="category-btn" data-category="Interviews">Interviews</button>
        <button class="category-btn" data-category="Tips & Tricks">Tips & Tricks</button>
    </div>
    
    <!-- Blog Grid with IMAGES -->
    <div class="blog-grid" id="blogGrid">
        <?php foreach($blogs as $blog): ?>
        <div class="blog-card" data-category="<?php echo $blog['category']; ?>" data-title="<?php echo strtolower($blog['title']); ?>">
            <div class="blog-image">
                <img src="images/blog<?php echo $blog['id']; ?>.jpg" alt="<?php echo $blog['title']; ?>" onerror="this.parentElement.innerHTML='<i class=\'fa-solid fa-film\' style=\'font-size:64px; color:#e50914; position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);\'></i>'">
                <span class="blog-category-tag"><?php echo $blog['category']; ?></span>
            </div>
            <div class="blog-content">
                <h3 class="blog-title"><?php echo $blog['title']; ?></h3>
                <div class="blog-meta">
                    <span><i class="fa-regular fa-calendar"></i> <?php echo $blog['date']; ?></span>
                    <span><i class="fa-regular fa-clock"></i> <?php echo $blog['read_time']; ?></span>
                    <span><i class="fa-regular fa-eye"></i> <?php echo $blog['views']; ?></span>
                </div>
                <p class="blog-excerpt"><?php echo $blog['excerpt']; ?></p>
                <div class="blog-author">
                    <div class="author-avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="author-info">
                        <h4><?php echo $blog['author']; ?></h4>
                        <p>Author</p>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Pagination -->
    <div class="pagination">
        <button class="page-btn"><i class="fa-solid fa-chevron-left"></i></button>
        <button class="page-btn active">1</button>
        <button class="page-btn">2</button>
        <button class="page-btn">3</button>
        <button class="page-btn"><i class="fa-solid fa-chevron-right"></i></button>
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

// ========== FILTER FUNCTIONALITY ==========
const searchInput = document.getElementById('searchInput');
const searchBtn = document.getElementById('searchBtn');
const categoryBtns = document.querySelectorAll('.category-btn');
const blogCards = document.querySelectorAll('.blog-card');

function filterBlogs() {
    const searchTerm = searchInput.value.toLowerCase();
    const activeCategory = document.querySelector('.category-btn.active').getAttribute('data-category');
    
    blogCards.forEach(card => {
        const cardCategory = card.getAttribute('data-category');
        const cardTitle = card.getAttribute('data-title');
        
        const matchesCategory = activeCategory === 'all' || cardCategory === activeCategory;
        const matchesSearch = searchTerm === '' || cardTitle.includes(searchTerm);
        
        if(matchesCategory && matchesSearch) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Category filter
categoryBtns.forEach(btn => {
    btn.addEventListener('click', function() {
        categoryBtns.forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        filterBlogs();
    });
});

// Search filter
searchBtn.addEventListener('click', filterBlogs);
searchInput.addEventListener('keypress', function(e) {
    if(e.key === 'Enter') filterBlogs();
});

// Blog card click - redirect to blog detail
document.querySelectorAll('.blog-card').forEach(card => {
    card.addEventListener('click', function() {
        const title = this.querySelector('.blog-title').innerText;
        alert(`Reading: ${title}\n\nBlog detail page coming soon!`);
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

// Pagination
document.querySelectorAll('.page-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        if(!this.classList.contains('active') && !this.innerHTML.includes('chevron')) {
            document.querySelectorAll('.page-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
});
</script>
</body>
</html>