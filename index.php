<?php
session_start();
include "connection.php";

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
$user_email = $is_logged_in ? $_SESSION['user_email'] : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title>JetFlix — Cinema Experience</title>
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
    background: #090909;
    color: #fff;
    overflow-x: hidden;
}

/* ========== NAVBAR - FULLY RESPONSIVE ========== */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 60px;
    background: rgba(0,0,0,0.5);
    height: 70px;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1000;
    backdrop-filter: blur(8px);
    transition: all 0.3s ease;
}

.navbar.scrolled {
    background: linear-gradient(to bottom, rgba(0,0,0,0.95), rgba(0,0,0,0.95));
    backdrop-filter: blur(8px);
    border-bottom: 1px solid rgba(229, 9, 20, 0.5);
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

.menu a:hover {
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

.dropdown-menu li a:hover {
    background: #e50914;
    color: white;
    padding-left: 25px;
}

/* Mobile Menu Button */
.menu-toggle {
    display: none;
    font-size: 24px;
    cursor: pointer;
    color: white;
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
    /* border-radius: 0 0 12px 12px; */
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
    transition: 0.3s;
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
        padding: 15px 30px;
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
    }
    .dropdown.active .dropdown-menu {
        display: block;
    }
    .menu-toggle {
        display: block;
    }
    .signup a {
        padding: 6px 16px;
        font-size: 12px;
    }
}

/* ========== CAROUSEL SECTION ========== */
.carousel {
    width: 100%;
    height: 100vh;
    position: relative;
    overflow: hidden;
    background: #000;
}

.list {
    width: 100%;
    height: 100%;
    position: relative;
}

.list .item {
    width: 350px;
    height: 500px;
    position: absolute;
    top: 65%;
    left: 65%;
    transform: translateY(-65%);
    border-radius: 20px;
    overflow: hidden;
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
    box-shadow: 0 25px 50px rgba(0,0,0,0.45);
    transition: 0.6s cubic-bezier(0.2, 0.9, 0.4, 1.1);
    z-index: 10;
    cursor: pointer;
}

.list .item::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.6), rgba(0,0,0,0.5));
    z-index: 1;
}

.list .item:nth-child(1),
.list .item:nth-child(2) {
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    transform: translate(0,0);
    border-radius: 0;
}

.list .item:nth-child(1)::before,
.list .item:nth-child(2)::before {
    background: linear-gradient(to right, rgba(0,0,0,0.30) 18%, rgba(0,0,0,0.75) 55%, rgba(0,0,0,0.30) 100%);
}

.list .item:nth-child(3) { left: 66%; }
.list .item:nth-child(4) { left: calc(66% + 400px); }
.list .item:nth-child(5) { left: calc(66% + 800px); }
.list .item:nth-child(6) { left: calc(66% + 1200px); opacity: .55; }
.list .item:nth-child(n+7) { left: calc(66% + 1600px); opacity: 0; pointer-events: none; }

.item .content {
    position: absolute;
    top: 50%;
    left: 80px;
    transform: translateY(-50%);
    width: 540px;
    max-width: calc(100% - 120px);
    z-index: 2;
    display: none;
}

.list .item:nth-child(2) .content {
    display: block;
}

.content .title {
    font-size: 18px;
    color: #e50914;
    text-transform: uppercase;
    letter-spacing: 4px;
    font-weight: 700;
    opacity: 0;
    animation: fadeUp 0.7s ease 0.2s forwards;
}

.content .name {
    font-size: 68px;
    line-height: 1;
    margin-top: 10px;
    text-transform: uppercase;
    font-weight: 800;
    text-shadow: 0 4px 18px rgba(0,0,0,0.45);
    opacity: 0;
    animation: fadeUp 0.7s ease 0.35s forwards;
}

.rating-stars {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 16px;
    color: #FFD54A;
    font-size: 18px;
    opacity: 0;
    animation: fadeUp 0.7s ease 0.5s forwards;
}

.rating-text {
    margin-left: 10px;
    font-size: 14px;
    color: #ddd;
    font-weight: 500;
}

.meta {
    margin-top: 12px;
    font-size: 15px;
    color: #ddd;
    opacity: 0;
    animation: fadeUp 0.7s ease 0.65s forwards;
}

.des {
    margin-top: 16px;
    margin-bottom: 24px;
    font-size: 15px;
    line-height: 1.8;
    color: #f3f3f3;
    max-width: 600px;
    opacity: 0;
    animation: fadeUp 0.7s ease 0.8s forwards;
}

.btn {
    display: flex;
    gap: 12px;
    opacity: 0;
    animation: fadeUp 0.7s ease 0.95s forwards;
}

.btn button {
    border: none;
    cursor: pointer;
    border-radius: 8px;
    padding: 12px 28px;
    font-size: 14px;
    font-weight: 600;
    transition: 0.3s;
}

.btn button:first-child {
    background: #e50914;
    color: #fff;
}

.btn button:first-child:hover {
    background: #b80710;
    transform: translateY(-2px);
}

.btn button:last-child {
    background: transparent;
    border: 1px solid #fff;
    color: #fff;
}

.btn button:last-child:hover {
    background: #fff;
    color: #000;
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(70px);
        filter: blur(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
        filter: blur(0);
    }
}

.arrows {
    position: absolute;
    left: 80px;
    bottom: 70px;
    display: flex;
    gap: 12px;
    z-index: 100;
}

.arrows button {
    width: 50px;
    height: 50px;
    border: none;
    border-radius: 50%;
    background: #e50914;
    color: #fff;
    font-size: 20px;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 10px 25px rgba(229,9,20,0.25);
}

.arrows button:hover {
    background: #fff;
    color: #000;
}

.thumbs {
    position: absolute;
    right: 30px;
    bottom: 40px;
    width: 650px;
    max-width: calc(100% - 40px);
    z-index: 100;
    padding: 18px 14px;
    border-radius: 20px;
    background: transparent;
    overflow: hidden;
}

.thumb-track {
    display: flex;
    gap: 18px;
    overflow-x: auto;
    scroll-behavior: smooth;
    scrollbar-width: none;
}

.thumb-track::-webkit-scrollbar {
    display: none;
}

.thumb {
    width: 180px;
    height: 280px;
    flex-shrink: 0;
    position: relative;
    border-radius: 18px;
    overflow: hidden;
    cursor: pointer;
    opacity: 0.55;
    transform: scale(0.92);
    transition: all 0.35s ease;
    border: 2px solid transparent;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

.thumb.active {
    opacity: 1;
    transform: scale(1);
    border-color: #e50914;
    box-shadow: 0 14px 30px rgba(229,9,20,0.28);
}

.thumb:hover {
    opacity: 0.9;
    transform: scale(0.96);
}

.thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.thumb-info {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    padding: 12px 10px 10px;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
}

.thumb-info h4 {
    font-size: 13px;
    color: #fff;
    margin-bottom: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    font-weight: 600;
}

.thumb-info span {
    font-size: 11px;
    color: #d0d0d0;
    margin-bottom: 5px;
    display: block;
}

.thumb-rating {
    display: flex;
    align-items: center;
    gap: 2px;
    color: #FFD54A;
    font-size: 10px;
}

/* ========== TOP 10 SECTION ========== */
.top-ten-section {
    margin-top:50px;
    padding: 50px 0 30px;
    width: 100%;
}

.top-header-wrapper {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    max-width: 1300px;
    margin: 0 auto 30px auto;
    padding: 0 20px;
}

.top-header-wrapper h3 {
    color: white;
    font-size: 25px;
    font-weight: 100;
    border-left: 5px solid #e50914;
    padding-left: 18px;
}

.view-btn {
    color: #e50914;
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.view-btn:hover {
    color: #ff3b2e;
    transform: translateX(5px);
}

.slider-wrapper {
    position: relative;
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 20px;
}

.track {
    display: flex;
    gap: 70px;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding: 20px 10px 30px;
    scrollbar-width: none;
    -ms-overflow-style: none;
}

.track::-webkit-scrollbar {
    display: none;
}

.card {
    position: relative;
    width: 180px;
    height: 270px;
    flex-shrink: 0;
    cursor: pointer;
    transition: transform 0.3s;
    overflow: visible;
    box-shadow: 0 12px 28px rgba(0,0,0,0.5);
}

.card:hover {
    transform: scale(1.05);
}

.card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.rank {
    position: absolute;
    bottom: -30px;
    left: 120px;
    font-size: 100px;
    font-weight: 900;
    color: white;
    text-shadow: 5px 5px 12px rgba(0,0,0,0.9);
    z-index: 15;
    line-height: 1;
    pointer-events: none;
}

/* ========== FEATURED SECTION ========== */
.featured-section {
    margin-top:30px;
    padding: 50px 0;
    width: 100%;
}

.featured-header {
    max-width: 1300px;
    margin: 0 auto 30px auto;
    padding: 0 20px;
}

.featured-header h3 {
    color: white;
    font-size: 25px;
    font-weight: 100;
    border-left: 5px solid #e50914;
    padding-left: 18px;
}

.featured-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    flex-wrap: wrap;
}

/* Vertical Slider - Left Side */
.vertical-slider {
    width: 350px;
    background: #111;
    overflow: hidden;
    position: relative;
    height: 700px;
    border: 1px solid #222;
    line-height: 30px
}

.vertical-track {
    height: 100%;
    overflow-y: auto;
    scroll-behavior: smooth;
    padding: 10px;
    scrollbar-width: thin;
}

.vertical-track::-webkit-scrollbar {
    width: 5px;
}

.vertical-track::-webkit-scrollbar-track {
    background: #222;
    border-radius: 10px;
}

.vertical-track::-webkit-scrollbar-thumb {
    background: #e50914;
    border-radius: 10px;
}

.vertical-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    margin-bottom: 12px;
    background: #1a1a1a;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s;
    border: 2px solid transparent;
}

.vertical-item:hover {
    background: #222;
    transform: translateX(5px);
}

.vertical-item.active {
    border-color: #e50914;
    background: #222;
}

.vertical-rank {
    font-size: 28px;
    font-weight: 800;
    color: #e50914;
    min-width: 45px;
    text-align: center;
}

.vertical-img {
    margin-top: 20px;
    width: 80px;
    height: 110px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
}

.vertical-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.vertical-info {
    flex: 1;
}

.vertical-info h4 {
    font-size: 14px;
    margin-bottom: 5px;
    color: white;
    font-weight: 600;
}

.vertical-info .rating {
    font-size: 11px;
    color: #FFD54A;
}

/* Featured Movie - Right Side */
.featured-movie {
    flex: 1;
    position: relative;
    overflow: hidden;
    height: 700px;
    background-size: cover !important;
    background-position: center !important;
    background-repeat: no-repeat;
    transition: all 0.5s ease;
    cursor: pointer;
    z-index: 1;
    right: -20px;
    margin-right: -20px;
    border-radius: 0;
}
.featured-movie::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to bottom, 
                rgba(0,0,0,0.2) 0%,
                rgba(0,0,0,0.4) 30%,
                rgba(0,0,0,0.8) 70%,
                rgba(0,0,0,0.95) 100%);
    z-index: 1;
}

.featured-details {
    position: absolute;
    bottom: 100px;
    left: 0;
    right: 0;
    padding: 40px;
    z-index: 2;
    animation: slideUp 0.5s ease;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.featured-title {
    font-size: 42px;
    font-weight: 800;
    color: #e50914;
    margin-bottom: 12px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.featured-genre {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 15px;
}

.featured-genre span {
    background: rgba(229, 9, 20, 0.9);
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 12px;
    color: white;
    font-weight: 500;
}

.featured-meta {
    display: flex;
    gap: 20px;
    margin-bottom: 12px;
    color: #ddd;
    font-size: 14px;
}

.featured-rating {
    color: #FFD54A;
    margin-bottom: 15px;
    font-size: 18px;
}

.featured-description {
    color: #ccc;
    line-height: 1.6;
    margin-bottom: 25px;
    font-size: 14px;
    max-width: 80%;
}

.featured-buttons {
    display: flex;
    gap: 15px;
}

.featured-buttons button {
    padding: 12px 30px;
    border: none;
    border-radius: 30px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    font-size: 14px;
}

.btn-ticket {
    background: #e50914;
    color: white;
}

.btn-ticket:hover {
    background: #b80710;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(229,9,20,0.4);
}

.btn-trailer {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(5px);
    color: white;
    border: 1px solid rgba(255,255,255,0.3);
}

.btn-trailer:hover {
    background: #e50914;
    color: white;
    transform: translateY(-2px);
    border-color: #e50914;
}

/* ========== FAVOURITE PERSONALITIES SECTION ========== */
.personality-section {
    padding: 50px 0 70px;
    width: 100%;
    margin-top: 50px;
}

.personality-header {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    max-width: 1300px;
    margin: 0 auto 30px auto;
    padding: 0 20px;
}

.personality-header h3 {
    color: white;
    font-size: 25px;
    font-weight: 100;
    border-left: 5px solid #e50914;
    padding-left: 18px;
}

.view-personality-btn {
    color: #e50914;
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.view-personality-btn:hover {
    color: #ff3b2e;
    transform: translateX(5px);
}

.personality-slider-container {
    position: relative;
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 20px;
}

.personality-track {
    display: flex;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding: 20px 10px 30px;
    scrollbar-width: none;
    -ms-overflow-style: none;
}

.personality-track::-webkit-scrollbar {
    display: none;
}

.personality-card {
    flex: 0 0 auto;
    width: 180px;
    cursor: pointer;
}

.personality-card-inner {
    position: relative;
    width: 120px;
    height: 120px;
    overflow: hidden;
    transition: transform 0.3s;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.personality-card:hover .personality-card-inner {
    transform: scale(1.05);
}

.personality-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.personality-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
    padding: 20px 12px 12px;
    text-align: center;
    transition: all 0.3s;
}

.personality-name {
    color: white;
    font-size: 10px;
    font-weight: 100;
    margin-bottom: 3px;
}

.personality-role {
    color: #e50914;
    font-size: 11px;
    font-weight: 500;
}

.personality-card:hover .personality-overlay {
    padding-bottom: 15px;
}

.personality-card:hover .personality-name {
    font-size: 15px;
}

/* Slider arrows */
.personality-prev, .personality-next {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 55px;
    height: 55px;
    border: none;
    border-radius: 50%;
    background: rgba(0,0,0,0.8);
    color: white;
    font-size: 20px;
    cursor: pointer;
    transition: 0.3s;
    z-index: 10;
    backdrop-filter: blur(4px);
}

.personality-prev:hover, .personality-next:hover {
    background: #e50914;
}

.personality-prev {
    left: -10px;
}

.personality-next {
    right: -10px;
}

/* ========== GENRE SLIDER SECTION ========== */
.genre-section {
    padding: 50px 0 70px;
    width: 100%;
    margin-top: -60px;
}

.genre-header {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    max-width: 1300px;
    margin: 0 auto 30px auto;
    padding: 0 20px;
}

.genre-header h3 {
    color: white;
    font-size: 25px;
    font-weight: 100;
    border-left: 5px solid #e50914;
    padding-left: 18px;
}

.genre-header h3 i {
    color: #e50914;
    margin-right: 10px;
}

.view-genre-btn {
    color: #e50914;
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.view-genre-btn:hover {
    color: #ff3b2e;
    transform: translateX(5px);
}

.genre-slider-container {
    position: relative;
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 20px;
}

.genre-track {
    display: flex;
    gap: 20px;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding: 20px 10px 30px;
    scrollbar-width: none;
    -ms-overflow-style: none;
}

.genre-track::-webkit-scrollbar {
    display: none;
}

.genre-card {
    flex: 0 0 auto;
    width: 250px;
    height:150px;
    cursor: pointer;
    transition: transform 0.3s;
}

.genre-card:hover {
    transform: translateY(-5px);
}

.genre-card-inner {
    position: relative;
    width: 100%;
    height: 100px;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.genre-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

.genre-card:hover img {
    transform: scale(1.1);
}

.genre-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    transition: all 0.3s;
}

.genre-name {
    color: #ff0000;
    font-size: 20px;
    font-weight: 500;
    margin-bottom: 10px;
    text-transform: uppercase;
    letter-spacing: 2px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.genre-count {
    color: rgba(255,255,255,0.9);
    font-size: 14px;
    font-weight: 500;
}

/* Slider arrows */
.genre-prev, .genre-next {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 45px;
    height: 45px;
    border: none;
    border-radius: 50%;
    background: rgba(0,0,0,0.8);
    color: white;
    font-size: 20px;
    cursor: pointer;
    transition: 0.3s;
    z-index: 10;
    backdrop-filter: blur(4px);
}

.genre-prev:hover, .genre-next:hover {
    background: #e50914;
}

.genre-prev {
    left: -10px;
}

.genre-next {
    right: -10px;
}

/* ========== POPULAR MOVIES SLIDER ========== */
.popular-section {
    padding: 30px 0 70px;
    width: 100%;
}

.popular-header {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    max-width: 1300px;
    margin: 0 auto 30px auto;
    padding: 0 20px;
}

.popular-header h3 {
    color: white;
    font-size: 25px;
    font-weight: 100;
    border-left: 5px solid #e50914;
    padding-left: 18px;
}

.view-all-btn {
    color: #e50914;
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.view-all-btn:hover {
    color: #ff3b2e;
    transform: translateX(5px);
}

.popular-slider-container {
    position: relative;
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 20px;
}

.popular-track {
    display: flex;
    gap: 20px;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding: 20px 10px 30px;
    scrollbar-width: none;
    -ms-overflow-style: none;
}

.popular-track::-webkit-scrollbar {
    display: none;
}

.popular-card {
    flex: 0 0 auto;
    width: 220px;
    cursor: pointer;
}

.popular-card-inner {
    position: relative;
    width: 100%;
    height: 330px;
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.3s;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.popular-card:hover .popular-card-inner {
    transform: scale(1.05);
}

.popular-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.popular-card-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    opacity: 0;
    transition: opacity 0.3s;
    gap: 15px;
}

.popular-card:hover .popular-card-overlay {
    opacity: 1;
}

.play-button {
    width: 60px;
    height: 60px;
    background: #e50914;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    transition: 0.3s;
    cursor: pointer;
}

.play-button i {
    font-size: 24px;
    color: white;
    margin-left: 5px;
}

.play-button:hover {
    transform: scale(1.1);
    background: #ff0a1a;
}

.movie-title {
    color: white;
    font-size: 16px;
    font-weight: 600;
    text-align: center;
    padding: 0 10px;
}

.slider-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 45px;
    height: 45px;
    border: none;
    border-radius: 50%;
    background: rgba(0,0,0,0.8);
    color: white;
    font-size: 20px;
    cursor: pointer;
    transition: 0.3s;
    z-index: 10;
    backdrop-filter: blur(4px);
}

.slider-arrow:hover {
    background: #e50914;
}

.popular-prev {
    left: -10px;
}

.popular-next {
    right: -10px;
}

.arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 42px;
    height: 42px;
    border: 1px solid rgba(255,255,255,0.5);
    border-radius: 50%;
    background: rgba(0,0,0,0.7);
    color: #fff;
    cursor: pointer;
    z-index: 20;
    font-size: 22px;
    transition: 0.3s;
}

.arrow:hover {
    background: #e50914;
    border-color: #e50914;
}

.left {
    left: 0px;
}

.right {
    right: 0px;
}

.no-movies {
    text-align: center;
    color: #888;
    padding: 50px;
    width: 100%;
}

/* ========== FOOTER SECTION ========== */
.footer {
    background: #151515;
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

/* Responsive */
@media (max-width: 1100px) {
    .featured-container {
        flex-direction: column;
    }
    .vertical-slider {
        width: 100%;
        height: auto;
        max-height: 350px;
    }
    .vertical-track {
        display: flex;
        overflow-x: auto;
        overflow-y: hidden;
        gap: 15px;
    }
    .vertical-item {
        min-width: 280px;
    }
    .featured-movie {
        height: 500px;
    }
    .featured-details {
        padding: 25px;
    }
    .featured-title {
        font-size: 32px;
    }
    .featured-description {
        max-width: 100%;
    }
}

@media (max-width: 768px) {
    .navbar { padding: 12px 20px; height: 60px; }
    .featured-movie {
        height: 450px;
    }
    .featured-title { font-size: 24px; }
    .featured-details { padding: 20px; }
    .featured-description { font-size: 12px; }
    .featured-buttons button { padding: 8px 20px; font-size: 12px; }
    .track { gap: 45px; }
    .card { width: 135px; height: 200px; }
    .rank { font-size: 65px; bottom: -18px; left: -15px; -webkit-text-stroke: 2px #e50914; }
    .vertical-img { width: 65px; height: 90px; }
    .vertical-rank { font-size: 22px; min-width: 35px; }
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
        <li class="dropdown">
            <a href="#">Movies <i class="fa fa-caret-down"></i></a>
            <ul class="dropdown-menu">
                <li><a href="movies.php">All Movies</a></li>
            </ul>
        </li>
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

<?php
// Helper function for stars
function renderStars($rating){
    $rating = floatval($rating);
    $fullStars = floor($rating);
    $halfStar = (($rating - $fullStars) >= 0.5) ? 1 : 0;
    $emptyStars = 5 - $fullStars - $halfStar;
    $html = "";
    for($i = 0; $i < $fullStars; $i++) $html .= '<i class="fa-solid fa-star"></i>';
    if($halfStar) $html .= '<i class="fa-solid fa-star-half-stroke"></i>';
    for($i = 0; $i < $emptyStars; $i++) $html .= '<i class="fa-regular fa-star"></i>';
    return $html;
}

// Fetch carousel slides
$query_carousel = "SELECT * FROM carousel ORDER BY id DESC";
$result_carousel = mysqli_query($conn, $query_carousel);
$slides = [];
while($row = mysqli_fetch_assoc($result_carousel)){
    $slides[] = $row;
}

// Fetch top 10 movies for vertical slider
$query_top10 = "SELECT * FROM movies WHERE is_top_10 = 1 ORDER BY rating DESC LIMIT 10";
$result_top10 = mysqli_query($conn, $query_top10);
$top10_movies = [];
$rank = 1;
while($movie = mysqli_fetch_assoc($result_top10)){
    $movie['rank'] = $rank++;
    $top10_movies[] = $movie;
}

// Set first movie as default featured
$featured_movie = !empty($top10_movies) ? $top10_movies[0] : null;
?>

<!-- ========== CAROUSEL SECTION ========== -->
<div class="carousel">
    <div class="list">
        <?php foreach($slides as $row): ?>
        <div class="item" style="background-image:url('../admin/Upload_Images/<?php echo htmlspecialchars($row['image']); ?>');">
            <div class="content">
                <div class="title">JETFLIX</div>
                <div class="name"><?php echo htmlspecialchars($row['title']); ?></div>
                <div class="rating-stars">
                    <?php echo renderStars($row['rating']); ?>
                    <span class="rating-text"><?php echo htmlspecialchars($row['rating']); ?>/5</span>
                </div>
                <div class="meta">⏱ <?php echo htmlspecialchars($row['duration']); ?></div>
                <div class="des"><?php echo htmlspecialchars($row['description']); ?></div>
                <div class="btn">
                    <button onclick="window.location.href='booking.php?movie_id=<?php echo $row['movie_id'] ?? '1'; ?>'">Get Ticket</button>
                    <button>Watch Trailer</button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="arrows">
        <button class="prev">&#10094;</button>
        <button class="next">&#10095;</button>
    </div>
    <div class="thumbs">
        <div class="thumb-track">
            <?php foreach($slides as $row): ?>
            <div class="thumb" data-img="../admin/Upload_Images/<?php echo htmlspecialchars($row['image']); ?>">
                <img src="../admin/Upload_Images/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                <div class="thumb-info">
                    <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                    <span><?php echo htmlspecialchars($row['duration']); ?></span>
                    <div class="thumb-rating"><?php echo renderStars($row['rating']); ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ========== TOP 10 SECTION ========== -->
<div class="top-ten-section">
    <div class="top-header-wrapper">
        <h3>TOP 10 MOVIES TO WATCH</h3>
        <a href="movies.php" class="view-btn">View All <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="slider-wrapper">
        <button class="arrow left" id="topLeftArrow">&#10094;</button>
        <div class="track" id="topTrack">
            <?php 
            $query_top10_slider = "SELECT * FROM movies WHERE is_top_10 = 1 ORDER BY rating DESC LIMIT 10";
            $result_top10_slider = mysqli_query($conn, $query_top10_slider);
            $rank_slider = 1;
            if(mysqli_num_rows($result_top10_slider) > 0){
                while($movie = mysqli_fetch_assoc($result_top10_slider)){ 
                    $imgPath = "../admin/" . $movie['image'];
            ?>
            <div class="card" data-movie-id="<?php echo $movie['id']; ?>">
                <img src="<?php echo $imgPath; ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
                <div class="rank"><?php echo $rank_slider; ?></div>
            </div>
            <?php $rank_slider++; } } else { echo '<div class="no-movies">No movies in Top 10 yet.</div>'; } ?>
        </div>
        <button class="arrow right" id="topRightArrow">&#10095;</button>
    </div>
</div>

<!-- ========== FEATURED SECTION ========== -->
<div class="featured-section">
    <div class="featured-header">
        <h3>FEATURED MOVIE</h3>
    </div>
    
    <div class="featured-container">
        <!-- Left Side - Vertical Slider -->
        <div class="vertical-slider">
            <div class="vertical-track" id="verticalTrack">
                <?php foreach($top10_movies as $movie): ?>
                <div class="vertical-item" data-movie-id="<?php echo $movie['id']; ?>" data-movie='<?php echo json_encode($movie); ?>'>
                    <div class="vertical-rank">#<?php echo $movie['rank']; ?></div>
                    <div class="vertical-img">
                        <img src="../admin/<?php echo $movie['image']; ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
                    </div>
                    <div class="vertical-info">
                        <h4><?php echo htmlspecialchars($movie['title']); ?></h4>
                        <div class="rating"><?php echo renderStars($movie['rating']); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Right Side - Featured Movie -->
        <div class="featured-movie" id="featuredMovie" style="background-image: url('../admin/<?php echo $featured_movie ? $featured_movie['image'] : ''; ?>');">
            <?php if($featured_movie): ?>
            <div class="featured-details">
                <h2 class="featured-title"><?php echo htmlspecialchars($featured_movie['title']); ?></h2>
                <div class="featured-genre">
                    <?php 
                    $genres = explode(',', $featured_movie['genre']);
                    foreach($genres as $genre){
                        echo '<span>' . trim(htmlspecialchars($genre)) . '</span>';
                    }
                    ?>
                </div>
                <div class="featured-meta">
                    <span><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($featured_movie['duration']); ?></span>
                    <span><i class="fa-regular fa-calendar"></i> <?php echo date('Y', strtotime($featured_movie['release_date'] ?? 'now')); ?></span>
                </div>
                <div class="featured-rating">
                    <?php echo renderStars($featured_movie['rating']); ?>
                    <span style="color: #ddd; margin-left: 10px;"><?php echo $featured_movie['rating']; ?>/5</span>
                </div>
                <div class="featured-description">
                    <?php echo htmlspecialchars(substr($featured_movie['description'], 0, 180)) . '...'; ?>
                </div>
                <div class="featured-buttons">
                    <button class="btn-ticket" onclick="window.location.href='booking.php?movie_id=<?php echo $featured_movie['id']; ?>'">
                        <i class="fa-solid fa-ticket"></i> Get Ticket
                    </button>
                    <button class="btn-trailer" onclick="watchTrailer('<?php echo htmlspecialchars($featured_movie['movie_link']); ?>')">
                        <i class="fa-solid fa-play"></i> Watch Trailer
                    </button>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ========== FAVOURITE PERSONALITIES SLIDER ========== -->
<div class="personality-section">
    <div class="personality-header">
        <h3>YOUR FAVOURITE PERSONALITIES</h3>
        <a href="movies.php" class="view-personality-btn">View All <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="personality-slider-container">
        <button class="slider-arrow personality-prev" id="personalityPrev">&#10094;</button>
        <div class="personality-track" id="personalityTrack">
            <!-- Personality 1 -->
            <div class="personality-card">
                <div class="personality-card-inner">
                    <img src="./02.webp" alt="Shah Rukh Khan">
                    <div class="personality-overlay">
                        <h4 class="personality-name">Shah Rukh Khan</h4>
                        <p class="personality-role">Actor</p>
                    </div>
                </div>
            </div>
            
            <!-- Personality 2 -->
            <div class="personality-card">
                <div class="personality-card-inner">
                    <img src="./03.webp" alt="Aamir Khan">
                    <div class="personality-overlay">
                        <h4 class="personality-name">Aamir Khan</h4>
                        <p class="personality-role">Actor</p>
                    </div>
                </div>
            </div>
            
            <!-- Personality 3 -->
            <div class="personality-card">
                <div class="personality-card-inner">
                    <img src="./04.webp" alt="Salman Khan">
                    <div class="personality-overlay">
                        <h4 class="personality-name">Salman Khan</h4>
                        <p class="personality-role">Actor</p>
                    </div>
                </div>
            </div>
            
            <!-- Personality 4 -->
            <div class="personality-card">
                <div class="personality-card-inner">
                    <img src="./05.webp" alt="Deepika Padukone">
                    <div class="personality-overlay">
                        <h4 class="personality-name">Deepika Padukone</h4>
                        <p class="personality-role">Actress</p>
                    </div>
                </div>
            </div>
            
            <!-- Personality 5 -->
            <div class="personality-card">
                <div class="personality-card-inner">
                    <img src="./06.webp" alt="Priyanka Chopra">
                    <div class="personality-overlay">
                        <h4 class="personality-name">Priyanka Chopra</h4>
                        <p class="personality-role">Actress</p>
                    </div>
                </div>
            </div>
            
            <!-- Personality 6 -->
            <div class="personality-card">
                <div class="personality-card-inner">
                    <img src="./07.webp" alt="Ranbir Kapoor">
                    <div class="personality-overlay">
                        <h4 class="personality-name">Ranbir Kapoor</h4>
                        <p class="personality-role">Actor</p>
                    </div>
                </div>
            </div>
            
            <!-- Personality 7 -->
            <div class="personality-card">
                <div class="personality-card-inner">
                    <img src="./08.webp" alt="Alia Bhatt">
                    <div class="personality-overlay">
                        <h4 class="personality-name">Alia Bhatt</h4>
                        <p class="personality-role">Actress</p>
                    </div>
                </div>
            </div>

            <!-- Personality 8 -->
            <div class="personality-card">
                <div class="personality-card-inner">
                    <img src="./09.webp" alt="Alia Bhatt">
                    <div class="personality-overlay">
                        <h4 class="personality-name">Alia Bhatt</h4>
                        <p class="personality-role">Actress</p>
                    </div>
                </div>
            </div>
            
            <!-- Personality 9 -->
            <div class="personality-card">
                <div class="personality-card-inner">
                    <img src="./10.webp" alt="Alia Bhatt">
                    <div class="personality-overlay">
                        <h4 class="personality-name">Alia Bhatt</h4>
                        <p class="personality-role">Actress</p>
                    </div>
                </div>
            </div>

            <!-- Personality 10 -->
            <div class="personality-card">
                <div class="personality-card-inner">
                    <img src="./11.webp" alt="Alia Bhatt">
                    <div class="personality-overlay">
                        <h4 class="personality-name">Alia Bhatt</h4>
                        <p class="personality-role">Actress</p>
                    </div>
                </div>
            </div>

            <!-- Personality 11 -->
            <div class="personality-card">
                <div class="personality-card-inner">
                    <img src="./12.webp" alt="Hrithik Roshan">
                    <div class="personality-overlay">
                        <h4 class="personality-name">Hrithik Roshan</h4>
                        <p class="personality-role">Actor</p>
                    </div>
                </div>
            </div>
        </div>
        <button class="slider-arrow personality-next" id="personalityNext">&#10095;</button>
    </div>
</div>

<!-- ========== GENRE SLIDER SECTION ========== -->
<div class="genre-section">
    <div class="genre-header">
        <h3>GENRE</h3>
        <a href="movies.php" class="view-genre-btn">View All <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    
    <div class="genre-slider-container">
        <button class="slider-arrow genre-prev" id="genrePrev">&#10094;</button>
        <div class="genre-track" id="genreTrack">
            <!-- Genre 1 - Action -->
            <div class="genre-card" data-genre="Action">
                <div class="genre-card-inner">
                    <img src="./action.webp" alt="Action">
                    <div class="genre-overlay">
                        <h3 class="genre-name">ACTION</h3>
                        <p class="genre-count">150+ Movies</p>
                    </div>
                </div>
            </div>
            
            <!-- Genre 2 - Comedy -->
            <div class="genre-card" data-genre="Comedy">
                <div class="genre-card-inner">
                    <img src="./cmd.avif" alt="Comedy">
                    <div class="genre-overlay">
                        <h3 class="genre-name">COMEDY</h3>
                        <p class="genre-count">120+ Movies</p>
                    </div>
                </div>
            </div>
            
            <!-- Genre 3 - Drama -->
            <div class="genre-card" data-genre="Drama">
                <div class="genre-card-inner">
                    <img src="./drama.avif" alt="Drama">
                    <div class="genre-overlay">
                        <h3 class="genre-name">DRAMA</h3>
                        <p class="genre-count">180+ Movies</p>
                    </div>
                </div>
            </div>
            
            <!-- Genre 4 - Horror -->
            <div class="genre-card" data-genre="Horror">
                <div class="genre-card-inner">
                    <img src="./horor.webp" alt="Horror">
                    <div class="genre-overlay">
                        <h3 class="genre-name">HORROR</h3>
                        <p class="genre-count">90+ Movies</p>
                    </div>
                </div>
            </div>
            
            <!-- Genre 5 - Romance -->
            <div class="genre-card" data-genre="Romance">
                <div class="genre-card-inner">
                    <img src="./romnc.webp" alt="Romance">
                    <div class="genre-overlay">
                        <h3 class="genre-name">ROMANCE</h3>
                        <p class="genre-count">110+ Movies</p>
                    </div>
                </div>
            </div>
            
            <!-- Genre 6 - Sci-Fi -->
            <div class="genre-card" data-genre="Sci-Fi">
                <div class="genre-card-inner">
                    <img src="./sci-fi.jpg" alt="Sci-Fi">
                    <div class="genre-overlay">
                        <h3 class="genre-name">SCI-FI</h3>
                        <p class="genre-count">85+ Movies</p>
                    </div>
                </div>
            </div>
            
            <!-- Genre 7 - Thriller -->
            <div class="genre-card" data-genre="Thriller">
                <div class="genre-card-inner">
                    <img src="./thriller.avif" alt="Thriller">
                    <div class="genre-overlay">
                        <h3 class="genre-name">THRILLER</h3>
                        <p class="genre-count">95+ Movies</p>
                    </div>
                </div>
            </div>
            
            <!-- Genre 8 - Animation -->
            <div class="genre-card" data-genre="Animation">
                <div class="genre-card-inner">
                    <img src="./animation.avif" alt="Animation">
                    <div class="genre-overlay">
                        <h3 class="genre-name">ANIMATION</h3>
                        <p class="genre-count">70+ Movies</p>
                    </div>
                </div>
            </div>
            
            <!-- Genre 9 - Adventure -->
            <div class="genre-card" data-genre="Adventure">
                <div class="genre-card-inner">
                    <img src="./adv.webp" alt="Adventure">
                    <div class="genre-overlay">
                        <h3 class="genre-name">ADVENTURE</h3>
                        <p class="genre-count">100+ Movies</p>
                    </div>
                </div>
            </div>
            
            <!-- Genre 10 - Crime -->
            <div class="genre-card" data-genre="Crime">
                <div class="genre-card-inner">
                    <img src="./crime.jpg" alt="Crime">
                    <div class="genre-overlay">
                        <h3 class="genre-name">CRIME</h3>
                        <p class="genre-count">80+ Movies</p>
                    </div>
                </div>
            </div>
        </div>
        <button class="slider-arrow genre-next" id="genreNext">&#10095;</button>
    </div>
</div>

<!-- ========== POPULAR MOVIES SLIDER ========== -->
<div class="popular-section">
    <div class="popular-header">
        <h3>POPULAR MOVIES</h3>
        <a href="movies.php" class="view-all-btn">View All <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="popular-slider-container">
        <button class="slider-arrow popular-prev" id="popularPrev">&#10094;</button>
        <div class="popular-track" id="popularTrack">
            <?php 
            $query_popular = "SELECT * FROM movies WHERE is_popular = 1 ORDER BY rating DESC LIMIT 15";
            $result_popular = mysqli_query($conn, $query_popular);
            if(mysqli_num_rows($result_popular) > 0){
                while($movie = mysqli_fetch_assoc($result_popular)){
                    $movie_id = $movie['id'];
                    $movie_title = htmlspecialchars($movie['title']);
                    $movie_image = $movie['image'];
            ?>
            <div class="popular-card" data-movie-id="<?php echo $movie_id; ?>">
                <div class="popular-card-inner">
                    <img src="../admin/<?php echo $movie_image; ?>" alt="<?php echo $movie_title; ?>">
                    <div class="popular-card-overlay">
                        <div class="play-button"><i class="fa-solid fa-play"></i></div>
                        <h4 class="movie-title"><?php echo $movie_title; ?></h4>
                    </div>
                </div>
            </div>
            <?php } } else { echo '<div class="no-movies">No popular movies added yet.</div>'; } ?>
        </div>
        <button class="slider-arrow popular-next" id="popularNext">&#10095;</button>
    </div>
</div>

<!-- ========== FOOTER SECTION ========== -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-row">
            <!-- Column 1 - Logo & About -->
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
            
            <!-- Column 2 - Quick Links -->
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
            
            <!-- Column 3 - My Bookings -->
            <div class="footer-col">
                <h3>My Bookings</h3>
                <ul>
                    <li><a href="checkout.php"><i class="fa-solid fa-angle-right"></i> Checkout</a></li>
                    <li><a href="order_booking.php"><i class="fa-solid fa-angle-right"></i> Order Booking</a></li>
                </ul>
            </div>
            
            <!-- Column 4 - Newsletter -->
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
        
        <!-- Footer Bottom -->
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

// ========== NAVBAR SCROLL EFFECT ==========
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    if(window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// ========== CAROUSEL LOGIC ==========
const listEl = document.querySelector('.list');
const nextBtn = document.querySelector('.next');
const prevBtn = document.querySelector('.prev');
const thumbTrack = document.querySelector('.thumb-track');

function getItems() { return document.querySelectorAll('.list .item'); }
function getThumbs() { return document.querySelectorAll('.thumb'); }

function updateThumbs() {
    const items = getItems();
    const thumbs = getThumbs();
    thumbs.forEach(t => t.classList.remove('active'));
    if(items.length > 1) {
        const activeBg = items[1].style.backgroundImage;
        thumbs.forEach(thumb => {
            const imgPath = thumb.getAttribute('data-img');
            if(activeBg && activeBg.includes(imgPath)) {
                thumb.classList.add('active');
                if(thumbTrack) {
                    const offset = thumb.offsetLeft - (thumbTrack.clientWidth/2) + (thumb.clientWidth/2);
                    thumbTrack.scrollTo({ left: offset, behavior: 'smooth' });
                }
            }
        });
    }
}

function moveNext() { const items = getItems(); if(items.length) { listEl.appendChild(items[0]); updateThumbs(); } }
function movePrev() { const items = getItems(); if(items.length) { listEl.prepend(items[items.length-1]); updateThumbs(); } }

if(nextBtn && prevBtn) {
    nextBtn.addEventListener('click', moveNext);
    prevBtn.addEventListener('click', movePrev);
}

getThumbs().forEach(thumb => {
    thumb.addEventListener('click', function() {
        const clickedImg = this.getAttribute('data-img');
        let items = Array.from(getItems());
        let safety = 0;
        while(items[1] && !items[1].style.backgroundImage.includes(clickedImg) && safety < items.length + 5) {
            listEl.appendChild(items[0]);
            items = Array.from(getItems());
            safety++;
        }
        updateThumbs();
    });
});

let autoSlide = setInterval(moveNext, 4000);
function resetAutoSlide() { clearInterval(autoSlide); autoSlide = setInterval(moveNext, 4000); }
if(nextBtn) nextBtn.addEventListener('click', resetAutoSlide);
if(prevBtn) prevBtn.addEventListener('click', resetAutoSlide);
getThumbs().forEach(t => t.addEventListener('click', resetAutoSlide));
updateThumbs();

// ========== TOP 10 SCROLL ==========
const topTrack = document.getElementById('topTrack');
const topLeft = document.getElementById('topLeftArrow');
const topRight = document.getElementById('topRightArrow');
if(topTrack && topLeft && topRight){
    topLeft.onclick = () => topTrack.scrollBy({ left: -320, behavior: 'smooth' });
    topRight.onclick = () => topTrack.scrollBy({ left: 320, behavior: 'smooth' });
    let autoTop = setInterval(() => topTrack.scrollBy({ left: 280, behavior: 'smooth' }), 4000);
    topTrack.addEventListener('scroll', () => { clearInterval(autoTop); autoTop = setInterval(() => topTrack.scrollBy({ left: 280, behavior: 'smooth' }), 4000); });
    topLeft.addEventListener('click', () => { clearInterval(autoTop); autoTop = setInterval(() => topTrack.scrollBy({ left: 280, behavior: 'smooth' }), 4000); });
    topRight.addEventListener('click', () => { clearInterval(autoTop); autoTop = setInterval(() => topTrack.scrollBy({ left: 280, behavior: 'smooth' }), 4000); });
}

// ========== FEATURED SECTION FUNCTIONS ==========
function updateFeaturedMovie(movieData) {
    const featuredDiv = document.getElementById('featuredMovie');
    const genres = movieData.genre.split(',');
    let genreHtml = '';
    genres.forEach(genre => {
        genreHtml += `<span>${genre.trim()}</span>`;
    });
    
    featuredDiv.style.backgroundImage = `url('../admin/${movieData.image}')`;
    
    featuredDiv.innerHTML = `
        <div class="featured-details">
            <h2 class="featured-title">${movieData.title}</h2>
            <div class="featured-genre">${genreHtml}</div>
            <div class="featured-meta">
                <span><i class="fa-regular fa-clock"></i> ${movieData.duration}</span>
                <span><i class="fa-regular fa-calendar"></i> ${movieData.release_date ? new Date(movieData.release_date).getFullYear() : '2024'}</span>
            </div>
            <div class="featured-rating">
                ${renderStarsStatic(movieData.rating)}
                <span style="color: #ddd; margin-left: 10px;">${movieData.rating}/5</span>
            </div>
            <div class="featured-description">
                ${movieData.description.substring(0, 180)}...
            </div>
            <div class="featured-buttons">
                <button class="btn-ticket" onclick="window.location.href='booking.php?movie_id=${movieData.id}'">
                    <i class="fa-solid fa-ticket"></i> Get Ticket
                </button>
                <button class="btn-trailer" onclick="watchTrailer('${movieData.movie_link || ''}')">
                    <i class="fa-solid fa-play"></i> Watch Trailer
                </button>
            </div>
        </div>
    `;
}

function renderStarsStatic(rating) {
    rating = parseFloat(rating);
    let fullStars = Math.floor(rating);
    let halfStar = (rating - fullStars) >= 0.5 ? 1 : 0;
    let emptyStars = 5 - fullStars - halfStar;
    let html = '';
    for(let i = 0; i < fullStars; i++) html += '<i class="fa-solid fa-star"></i>';
    if(halfStar) html += '<i class="fa-solid fa-star-half-stroke"></i>';
    for(let i = 0; i < emptyStars; i++) html += '<i class="fa-regular fa-star"></i>';
    return html;
}

function watchTrailer(link) {
    if(link && link !== '') {
        window.open(link, '_blank');
    } else {
        alert('Trailer not available');
    }
}

// Handle vertical item clicks
document.querySelectorAll('.vertical-item').forEach(item => {
    item.addEventListener('click', function() {
        document.querySelectorAll('.vertical-item').forEach(i => i.classList.remove('active'));
        this.classList.add('active');
        const movieData = JSON.parse(this.getAttribute('data-movie'));
        updateFeaturedMovie(movieData);
    });
});

// Set first item as active by default
if(document.querySelector('.vertical-item')) {
    document.querySelector('.vertical-item').classList.add('active');
}

// ========== POPULAR MOVIES SCROLL ==========
const popTrack = document.getElementById('popularTrack');
const popPrev = document.getElementById('popularPrev');
const popNext = document.getElementById('popularNext');
if(popTrack && popPrev && popNext){
    popPrev.onclick = () => popTrack.scrollBy({ left: -260, behavior: 'smooth' });
    popNext.onclick = () => popTrack.scrollBy({ left: 260, behavior: 'smooth' });
    let autoPop = setInterval(() => popTrack.scrollBy({ left: 240, behavior: 'smooth' }), 4000);
    popTrack.addEventListener('scroll', () => { clearInterval(autoPop); autoPop = setInterval(() => popTrack.scrollBy({ left: 240, behavior: 'smooth' }), 4000); });
    popPrev.addEventListener('click', () => { clearInterval(autoPop); autoPop = setInterval(() => popTrack.scrollBy({ left: 240, behavior: 'smooth' }), 4000); });
    popNext.addEventListener('click', () => { clearInterval(autoPop); autoPop = setInterval(() => popTrack.scrollBy({ left: 240, behavior: 'smooth' }), 4000); });
}

// ========== CARD CLICK REDIRECT ==========
document.querySelectorAll('.popular-card, .card').forEach(card => {
    card.addEventListener('click', (e) => {
        if(e.target.closest('.play-button')) return;
        const movieId = card.getAttribute('data-movie-id');
        if(movieId) window.location.href = `movie_details.php?id=${movieId}`;
    });
});

// ========== PERSONALITY SLIDER SCROLL ==========
const personalityTrack = document.getElementById('personalityTrack');
const personalityPrev = document.getElementById('personalityPrev');
const personalityNext = document.getElementById('personalityNext');

if(personalityTrack && personalityPrev && personalityNext){
    personalityPrev.onclick = () => personalityTrack.scrollBy({ left: -200, behavior: 'smooth' });
    personalityNext.onclick = () => personalityTrack.scrollBy({ left: 200, behavior: 'smooth' });
    
    let autoPersonality = setInterval(() => personalityTrack.scrollBy({ left: 180, behavior: 'smooth' }), 4000);
    
    personalityTrack.addEventListener('scroll', () => { 
        clearInterval(autoPersonality); 
        autoPersonality = setInterval(() => personalityTrack.scrollBy({ left: 180, behavior: 'smooth' }), 4000); 
    });
    
    personalityPrev.addEventListener('click', () => { 
        clearInterval(autoPersonality); 
        autoPersonality = setInterval(() => personalityTrack.scrollBy({ left: 180, behavior: 'smooth' }), 4000); 
    });
    
    personalityNext.addEventListener('click', () => { 
        clearInterval(autoPersonality); 
        autoPersonality = setInterval(() => personalityTrack.scrollBy({ left: 180, behavior: 'smooth' }), 4000); 
    });
}

// Personality card click
document.querySelectorAll('.personality-card').forEach(card => {
    card.addEventListener('click', () => {
        const name = card.querySelector('.personality-name').innerText;
        alert(`You clicked on ${name}`);
    });
});

// ========== GENRE SLIDER SCROLL ==========
const genreTrack = document.getElementById('genreTrack');
const genrePrev = document.getElementById('genrePrev');
const genreNext = document.getElementById('genreNext');

if(genreTrack && genrePrev && genreNext){
    genrePrev.onclick = () => genreTrack.scrollBy({ left: -220, behavior: 'smooth' });
    genreNext.onclick = () => genreTrack.scrollBy({ left: 220, behavior: 'smooth' });
    
    let autoGenre = setInterval(() => genreTrack.scrollBy({ left: 200, behavior: 'smooth' }), 5000);
    
    genreTrack.addEventListener('scroll', () => { 
        clearInterval(autoGenre); 
        autoGenre = setInterval(() => genreTrack.scrollBy({ left: 200, behavior: 'smooth' }), 5000); 
    });
    
    genrePrev.addEventListener('click', () => { 
        clearInterval(autoGenre); 
        autoGenre = setInterval(() => genreTrack.scrollBy({ left: 200, behavior: 'smooth' }), 5000); 
    });
    
    genreNext.addEventListener('click', () => { 
        clearInterval(autoGenre); 
        autoGenre = setInterval(() => genreTrack.scrollBy({ left: 200, behavior: 'smooth' }), 5000); 
    });
}

// ========== GENRE CLICK FILTER ==========
document.querySelectorAll('.genre-card').forEach(card => {
    card.addEventListener('click', function() {
        const genre = this.getAttribute('data-genre');
        showToast(`Loading ${genre} movies...`);
        window.location.href = `movies.php?genre=${encodeURIComponent(genre)}`;
    });
});

// Helper function for toast notification
function showToast(message) {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.innerHTML = `<i class="fa-solid fa-film"></i> ${message}`;
    toast.style.cssText = `
        position: fixed;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        background: #e50914;
        color: white;
        padding: 12px 28px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 500;
        z-index: 2500;
        animation: fadeInOut 2.5s ease;
    `;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2000);
}

// Add toast animation style
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeInOut {
        0% { opacity: 0; transform: translateX(-50%) translateY(20px); }
        15% { opacity: 1; transform: translateX(-50%) translateY(0); }
        85% { opacity: 1; transform: translateX(-50%) translateY(0); }
        100% { opacity: 0; transform: translateX(-50%) translateY(20px); }
    }
`;
document.head.appendChild(style);

// Newsletter Form
document.getElementById('newsletterForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const email = this.querySelector('input[type="email"]').value;
    if(email) {
        showToast('Thanks for subscribing! 🎉');
        this.reset();
    }
});
</script>
</body>
</html>